<?php

namespace App\Filament\Pages\Auth;

use App\Models\Business;
use App\Models\Category;
use App\Rules\CorporateEmail;
use App\Support\SiteConfig;
use Filament\Actions\Action;
use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Model;
use SensitiveParameter;

class RegisterBusiness extends BaseRegister
{
    public function form(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return $schema
            ->components([
                $this->getNameFormComponent()
                    ->label('Tu nombre')
                    ->placeholder('Ej. María López'),
                TextInput::make('business_name')
                    ->label('Negocio que representás')
                    ->placeholder('Ej. Burger House')
                    ->required()
                    ->maxLength(255),
                Select::make('category_id')
                    ->label('Rubro')
                    ->placeholder('Seleccioná un rubro')
                    ->options(fn () => Category::query()->orderBy('name')->pluck('name', 'id'))
                    ->searchable()
                    ->searchPrompt('Buscar rubro...')
                    ->required(),
                Select::make('department')
                    ->label('Departamento')
                    ->placeholder('Seleccioná un departamento')
                    ->options(fn () => array_combine(SiteConfig::departments(), SiteConfig::departments()))
                    ->required()
                    ->searchable()
                    ->searchPrompt('Buscar departamento...'),
                TextInput::make('phone')
                    ->label('Teléfono')
                    ->placeholder('Ej. 8888-8888')
                    ->tel()
                    ->required()
                    ->maxLength(30),
                TextInput::make('website')
                    ->label('Sitio web (opcional)')
                    ->placeholder('https://tu-negocio.com')
                    ->url()
                    ->maxLength(255),
                $this->getEmailFormComponent()
                    ->label('Correo corporativo')
                    ->placeholder('vos@tuempresa.com')
                    ->helperText('Debe ser @tuempresa.com. No se aceptan Gmail, Outlook ni Yahoo.')
                    ->rule(new CorporateEmail),
                $this->getPasswordFormComponent()
                    ->label('Contraseña')
                    ->placeholder('Mínimo 8 caracteres'),
                $this->getPasswordConfirmationFormComponent()
                    ->label('Confirmar contraseña')
                    ->placeholder('Repetí la contraseña'),
            ]);
    }

    public function getHeading(): string|\Illuminate\Contracts\Support\Htmlable|null
    {
        return 'Registra tu negocio';
    }

    public function getSubheading(): string|\Illuminate\Contracts\Support\Htmlable|null
    {
        return new \Illuminate\Support\HtmlString(
            'o <a href="'.filament()->getLoginUrl().'" class="fi-link text-sm font-semibold text-primary-600">iniciá sesión en tu cuenta</a>',
        );
    }

    public function getRegisterFormAction(): Action
    {
        return Action::make('register')
            ->label('Registrarse')
            ->submit('register');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRegistration(#[SensitiveParameter] array $data): Model
    {
        $domain = strtolower(explode('@', $data['email'])[1] ?? '');

        $business = Business::create([
            'name' => $data['business_name'],
            'phone' => $data['phone'],
            'department' => $data['department'],
            'website' => $data['website'] ?? null,
            'email_domain' => $domain,
            'category_id' => $data['category_id'] ?? null,
            'status' => 'pending',
        ]);

        unset($data['business_name'], $data['department'], $data['website'], $data['category_id']);

        $data['role'] = 'merchant';
        $data['business_id'] = $business->id;

        return $this->getUserModel()::create($data);
    }
}
