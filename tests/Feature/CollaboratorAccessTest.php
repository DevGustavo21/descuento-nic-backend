<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\User;
use App\Support\TeamPin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Tests\TestCase;

class CollaboratorAccessTest extends TestCase
{
    use RefreshDatabase;

    private function business(string $status = 'approved'): Business
    {
        return Business::create([
            'name' => 'Burger Test',
            'department' => 'Managua',
            'status' => $status,
        ]);
    }

    private function owner(Business $business): User
    {
        $user = User::create([
            'name' => 'Dueño',
            'email' => 'owner-'.Str::random(6).'@example.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_OWNER,
            'business_id' => $business->id,
            'is_active' => true,
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        return $user;
    }

    private function collaborator(Business $business, string $pin = '4821', bool $active = true): User
    {
        $user = User::create([
            'name' => 'Cajera',
            'email' => 'colab-'.Str::random(8).'@equipo.invalid',
            'password' => Hash::make(Str::random(40)),
            'role' => User::ROLE_COLLABORATOR,
            'business_id' => $business->id,
            'is_active' => $active,
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();
        $user->setPin($pin);

        return $user;
    }

    public function test_business_gets_a_team_code_on_create(): void
    {
        $business = $this->business();

        $this->assertMatchesRegularExpression('/^[A-Z0-9]{6}$/', $business->team_code);
    }

    public function test_pin_is_stored_hashed_not_plain(): void
    {
        $collab = $this->collaborator($this->business(), '4821');

        $this->assertNotSame('4821', $collab->pin_hash);
        $this->assertTrue($collab->pinMatches('4821'));
        $this->assertFalse($collab->pinMatches('4822'));
    }

    public function test_generated_pins_are_four_digits_not_weak_and_unique_in_business(): void
    {
        $business = $this->business();
        $existing = $this->collaborator($business, '4821');

        for ($i = 0; $i < 30; $i++) {
            $pin = TeamPin::generateFor($business);
            $this->assertMatchesRegularExpression('/^\d{4}$/', $pin);
            $this->assertFalse(TeamPin::isWeak($pin));
            $this->assertFalse($existing->pinMatches($pin));
        }
    }

    public function test_collaborator_logs_in_with_correct_pin_and_lands_on_canjear(): void
    {
        $business = $this->business();
        $collab = $this->collaborator($business, '4821');

        $this->get(route('caja.show', ['code' => $business->team_code]))
            ->assertOk()
            ->assertSee($business->name);

        $this->post(route('caja.login', ['code' => $business->team_code]), ['pin' => '4821'])
            ->assertRedirect(url('/negocio/canjear'));

        $this->assertAuthenticatedAs($collab);
        $this->assertNotNull($collab->fresh()->last_login_at);
    }

    public function test_wrong_pin_is_rejected_and_counts_attempts(): void
    {
        $business = $this->business();
        $this->collaborator($business, '4821');

        $this->from(route('caja.show', ['code' => $business->team_code]))
            ->post(route('caja.login', ['code' => $business->team_code]), ['pin' => '1111'])
            ->assertSessionHasErrors(['pin' => 'PIN incorrecto. Te quedan 4 intentos.']);

        $this->assertGuest();
    }

    public function test_pin_login_is_locked_after_five_wrong_attempts(): void
    {
        $business = $this->business();
        $this->collaborator($business, '4821');
        RateLimiter::clear('caja:'.$business->id.'|127.0.0.1');

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('caja.login', ['code' => $business->team_code]), ['pin' => '0001']);
        }

        // Even the right PIN is refused while locked out.
        $this->post(route('caja.login', ['code' => $business->team_code]), ['pin' => '4821'])
            ->assertSessionHasErrors('pin');

        $this->assertGuest();
    }

    public function test_inactive_collaborator_cannot_log_in(): void
    {
        $business = $this->business();
        $this->collaborator($business, '4821', active: false);

        $this->post(route('caja.login', ['code' => $business->team_code]), ['pin' => '4821'])
            ->assertSessionHasErrors('pin');

        $this->assertGuest();
    }

    public function test_pin_from_another_business_does_not_work(): void
    {
        $a = $this->business();
        $b = $this->business();
        $this->collaborator($a, '4821');

        $this->post(route('caja.login', ['code' => $b->team_code]), ['pin' => '4821'])
            ->assertSessionHasErrors('pin');

        $this->assertGuest();
    }

    public function test_unknown_or_unapproved_code_redirects_to_code_screen(): void
    {
        $pending = $this->business('pending');

        $this->get('/caja/NOPE99')->assertRedirect(route('caja.index'));
        $this->get(route('caja.show', ['code' => $pending->team_code]))->assertRedirect(route('caja.index'));
    }

    public function test_collaborator_can_only_reach_canjear(): void
    {
        $business = $this->business();
        $collab = $this->collaborator($business);

        $this->actingAs($collab);

        $this->get('/negocio/canjear')->assertOk();
        $this->get('/negocio')->assertRedirect(url('/negocio/canjear'));

        foreach (['/negocio/coupons', '/negocio/redemptions', '/negocio/branches', '/negocio/business-profile', '/negocio/equipo'] as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_owner_still_has_full_access_and_sees_team_page(): void
    {
        $business = $this->business();
        $owner = $this->owner($business);

        $this->actingAs($owner);

        foreach (['/negocio/coupons', '/negocio/redemptions', '/negocio/equipo', '/negocio/canjear'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_collaborator_logout_returns_to_pin_screen(): void
    {
        $business = $this->business();
        $collab = $this->collaborator($business);

        $this->actingAs($collab)
            ->post('/negocio/logout')
            ->assertRedirect(route('caja.show', ['code' => $business->team_code]));

        $this->assertGuest();
    }

    public function test_owner_logout_still_goes_to_owner_login(): void
    {
        $business = $this->business();
        $owner = $this->owner($business);

        $this->actingAs($owner)
            ->post('/negocio/logout')
            ->assertRedirect(url('/negocio/login'));
    }
}
