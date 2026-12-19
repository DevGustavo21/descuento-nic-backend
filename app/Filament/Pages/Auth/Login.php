<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class Login extends BaseLogin
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getEmailFormComponent()
                    ->label('Correo electrónico')
                    ->placeholder('vos@tuempresa.com')
                    ->extraInputAttributes(['autocomplete' => 'username']),
                $this->getPasswordFormComponent()
                    ->label('Contraseña')
                    ->placeholder('Tu contraseña')
                    ->extraInputAttributes(['autocomplete' => 'current-password']),
                $this->getRememberFormComponent()
                    ->label('Recordarme'),
            ]);
    }

    public function getHeading(): string|\Illuminate\Contracts\Support\Htmlable|null
    {
        return 'Bienvenido de nuevo';
    }

    public function getSubheading(): string|\Illuminate\Contracts\Support\Htmlable|null
    {
        $copy = filament()->getCurrentPanel()?->getId() === 'admin'
            ? 'Ingresá tu correo y contraseña para administrar DescuentoNic.'
            : 'Ingresá tu correo y contraseña para entrar al panel de tu comercio.';

        return new HtmlString('<span class="dn-login-sub">'.$copy.'</span>');
    }

    protected function getAuthenticateFormAction(): \Filament\Actions\Action
    {
        return parent::getAuthenticateFormAction()
            ->label('Continuar');
    }
}
