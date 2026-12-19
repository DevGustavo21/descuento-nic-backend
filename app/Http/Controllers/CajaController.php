<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Support\TeamPin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

/**
 * PIN login for collaborators (cashiers). They can only reach the Canjear page.
 */
class CajaController
{
    private const MAX_ATTEMPTS = 5;

    private const DECAY_SECONDS = 300;

    public function index(): View
    {
        return view('caja.index');
    }

    public function find(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:12'],
        ], [
            'code.required' => 'Ingresá el código del negocio.',
        ]);

        $business = $this->business($data['code']);

        if (! $business) {
            return back()->withInput()->withErrors(['code' => 'No encontramos un negocio con ese código.']);
        }

        return redirect()->route('caja.show', ['code' => $business->team_code]);
    }

    public function show(string $code): View|RedirectResponse
    {
        $business = $this->business($code);

        if (! $business) {
            return redirect()->route('caja.index')->withErrors(['code' => 'Este link ya no es válido. Pedile el nuevo al dueño del negocio.']);
        }

        return view('caja.pin', [
            'business' => $business,
        ]);
    }

    public function login(Request $request, string $code): RedirectResponse
    {
        $business = $this->business($code);

        if (! $business) {
            return redirect()->route('caja.index')->withErrors(['code' => 'Este link ya no es válido.']);
        }

        $key = 'caja:'.$business->id.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $minutes = (int) ceil(RateLimiter::availableIn($key) / 60);

            return back()->withErrors([
                'pin' => "Demasiados intentos. Probá de nuevo en {$minutes} ".($minutes === 1 ? 'minuto' : 'minutos').'.',
            ]);
        }

        $data = $request->validate([
            'pin' => ['required', 'digits:4'],
        ], [
            'pin.required' => 'Ingresá tu PIN.',
            'pin.digits' => 'El PIN tiene 4 dígitos.',
        ]);

        $user = TeamPin::findCollaborator($business, $data['pin']);

        if (! $user) {
            RateLimiter::hit($key, self::DECAY_SECONDS);
            $left = RateLimiter::remaining($key, self::MAX_ATTEMPTS);

            return back()->withErrors([
                'pin' => $left > 0
                    ? "PIN incorrecto. Te quedan {$left} ".($left === 1 ? 'intento' : 'intentos').'.'
                    : 'PIN incorrecto. Esperá unos minutos antes de volver a intentar.',
            ]);
        }

        RateLimiter::clear($key);

        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        return redirect()->to(url('/negocio/canjear'));
    }

    private function business(string $code): ?Business
    {
        $code = strtoupper(trim($code));

        if ($code === '') {
            return null;
        }

        return Business::query()
            ->where('team_code', $code)
            ->where('status', 'approved')
            ->first();
    }
}
