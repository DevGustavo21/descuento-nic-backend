<?php

namespace App\Http\Responses;

use Filament\Auth\Http\Responses\LogoutResponse as BaseLogoutResponse;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;

/**
 * Collaborators go back to their business PIN screen instead of the owner login.
 */
class LogoutResponse extends BaseLogoutResponse
{
    public function toResponse($request): RedirectResponse|Redirector
    {
        $code = app()->bound('dn.logout.team_code') ? app('dn.logout.team_code') : null;

        if (filled($code)) {
            return redirect()->route('caja.show', ['code' => $code]);
        }

        return parent::toResponse($request);
    }
}
