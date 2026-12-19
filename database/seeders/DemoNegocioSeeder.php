<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\BusinessBranch;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\User;
use Illuminate\Database\Seeder;
/**
 * Local-only demo merchant: Burger House with working login + fresh coupons.
 *
 *   php artisan db:seed --class=DemoNegocioSeeder
 *
 * Login: contacto@burgerhouse.com.ni / password
 */
class DemoNegocioSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('DemoNegocioSeeder solo corre en local/testing. Abortado.');

            return;
        }

        $this->callSilent(DatabaseSeeder::class);

        $category = Category::query()->where('slug', 'restaurantes')->first()
            ?? Category::query()->first();

        $business = Business::query()->updateOrCreate(
            ['slug' => 'burger-house'],
            [
                'name' => 'Burger House',
                'phone' => '+505 8888 1001',
                'email_domain' => 'burgerhouse.com.ni',
                'website' => 'https://burgerhouse.com.ni',
                'department' => 'Managua',
                'city' => 'Managua',
                'address' => 'Carretera a Masaya, km 7',
                'description' => 'Hamburguesas artesanales y combos para llevar o comer en local.',
                'category_id' => $category?->id,
                'status' => 'approved',
                'plan' => 'featured',
                'is_featured' => true,
                'featured_until' => now()->addMonths(3),
                'approved_at' => now(),
                'rejection_reason' => null,
                'rejected_at' => null,
            ],
        );

        BusinessBranch::query()->updateOrCreate(
            [
                'business_id' => $business->id,
                'name' => 'Sucursal Masaya',
            ],
            [
                'department' => 'Managua',
                'city' => 'Managua',
                'address' => 'Carretera a Masaya, km 7',
                'phone' => '+505 8888 1001',
                'is_main' => true,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'contacto@burgerhouse.com.ni'],
            [
                'name' => 'Dueño Burger House',
                'phone' => '+505 8888 1001',
                'password' => 'password',
                'role' => 'merchant',
                'business_id' => $business->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        // Drop stale demo coupons for this business, then seed fresh ones.
        Coupon::query()
            ->where('business_id', $business->id)
            ->whereIn('code', ['BURGER30', 'COMBO15', 'L2Q52FX', 'CEZ51B1', 'DEMO15'])
            ->delete();

        $coupons = [
            [
                'code' => 'BURGER30',
                'title' => 'Combo doble + bebida incluida',
                'discount_type' => 'percent',
                'discount_value' => 30,
                'max_redemptions' => 100,
                'channels' => ['store', 'whatsapp'],
            ],
            [
                'code' => 'COMBO15',
                'title' => '15% en combos familiares',
                'discount_type' => 'percent',
                'discount_value' => 15,
                'max_redemptions' => 80,
                'channels' => ['store'],
            ],
            [
                'code' => 'DEMO15',
                'title' => 'C$50 de descuento en compra mínima C$300',
                'discount_type' => 'amount',
                'discount_value' => 50,
                'max_redemptions' => 60,
                'channels' => ['store', 'whatsapp'],
            ],
        ];

        foreach ($coupons as $row) {
            Coupon::query()->updateOrCreate(
                [
                    'business_id' => $business->id,
                    'code' => $row['code'],
                ],
                [
                    'category_id' => $category?->id,
                    'title' => $row['title'],
                    'discount_type' => $row['discount_type'],
                    'discount_value' => $row['discount_value'],
                    'starts_at' => now()->subDay()->toDateString(),
                    'expires_at' => now()->addMonths(3)->toDateString(),
                    'max_redemptions' => $row['max_redemptions'],
                    'redemptions_count' => 0,
                    'channels' => $row['channels'],
                    'payment_methods' => ['cash', 'card', 'transfer'],
                    'terms' => 'No acumulable con otras promociones. Válido en sucursales participantes.',
                    'status' => 'active',
                    'force_expired_at' => null,
                ],
            );
        }

        $this->command?->info('Burger House listo.');
        $this->command?->line('  Panel:  /negocio/login');
        $this->command?->line('  Email:  contacto@burgerhouse.com.ni');
        $this->command?->line('  Clave:  password');
        $this->command?->line('  Cupones: BURGER30, COMBO15, DEMO15 (vigentes 3 meses)');
    }
}
