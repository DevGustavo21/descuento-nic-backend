<?php

namespace App\Filament\Negocio\Resources\Team;

use App\Filament\Negocio\Resources\Team\Pages\ManageTeam;
use App\Models\User;
use App\Support\TeamPin;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use UnitEnum;

class TeamResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $slug = 'equipo';

    protected static ?string $modelLabel = 'colaborador';

    protected static ?string $pluralModelLabel = 'equipo';

    protected static ?string $navigationLabel = 'Equipo';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::UserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Negocio';

    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isOwner() && (bool) auth()->user()?->business_id;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nombre')
                ->required()
                ->maxLength(80)
                ->placeholder('Ej. María López'),
            TextInput::make('phone')
                ->label('Teléfono (opcional)')
                ->tel()
                ->maxLength(30),
        ])->columns(['default' => 1, 'md' => 2]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Colaborador')
                    ->searchable()
                    ->weight('semibold')
                    ->description(fn (User $record): ?string => $record->phone),
                TextColumn::make('pin_hash')
                    ->label('PIN')
                    ->formatStateUsing(fn (?string $state): string => $state ? '••••' : 'Sin PIN')
                    ->color(fn (?string $state): string => $state ? 'gray' : 'danger'),
                TextColumn::make('last_login_at')
                    ->label('Último acceso')
                    ->since()
                    ->placeholder('Nunca'),
                TextColumn::make('redemptions_count')
                    ->label('Canjes')
                    ->counts('redemptions')
                    ->alignCenter(),
                ToggleColumn::make('is_active')
                    ->label('Activo'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Agregar colaborador')
                    ->icon(Heroicon::OutlinedPlus)
                    ->color('primary')
                    ->modalHeading('Nuevo colaborador')
                    ->modalDescription('Podrá entrar solo a Canjear, con el PIN que se genera al guardar.')
                    ->using(function (array $data): User {
                        $owner = auth()->user();
                        $business = $owner->business;

                        $user = new User([
                            'name' => $data['name'],
                            'phone' => $data['phone'] ?? null,
                            'email' => 'colab-'.Str::lower((string) Str::ulid()).'@equipo.invalid',
                            'password' => Hash::make(Str::random(40)),
                            'role' => User::ROLE_COLLABORATOR,
                            'business_id' => $business->id,
                            'is_active' => true,
                        ]);
                        $user->forceFill(['email_verified_at' => now()])->save();

                        $pin = TeamPin::generateFor($business);
                        $user->setPin($pin);

                        static::notifyPin($user, $pin);

                        return $user;
                    })
                    ->successNotification(null),
            ])
            ->recordActions([
                Action::make('newPin')
                    ->label('Nuevo PIN')
                    ->icon(Heroicon::OutlinedKey)
                    ->color('gray')
                    ->outlined()
                    ->requiresConfirmation()
                    ->modalHeading(fn (User $record): string => 'Nuevo PIN para '.$record->name)
                    ->modalDescription('El PIN anterior deja de funcionar de inmediato.')
                    ->modalSubmitActionLabel('Generar PIN')
                    ->action(function (User $record): void {
                        $pin = TeamPin::generateFor($record->business, except: $record);
                        $record->setPin($pin);
                        static::notifyPin($record, $pin);
                    }),
                EditAction::make()->color('gray')->outlined(),
                DeleteAction::make()->label('Quitar')->color('danger')->outlined(),
            ])
            ->emptyStateHeading('Todavía no tenés equipo')
            ->emptyStateDescription('Agregá a quienes atienden en caja: entran con un PIN de 4 dígitos y solo pueden canjear.')
            ->emptyStateIcon(Heroicon::OutlinedUserGroup);
    }

    public static function notifyPin(User $user, string $pin): void
    {
        Notification::make()
            ->title('PIN de '.$user->name.': '.$pin)
            ->body('Compartíselo en persona. Por seguridad no lo volvemos a mostrar; si lo pierde, generá uno nuevo.')
            ->success()
            ->persistent()
            ->send();
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('role', User::ROLE_COLLABORATOR)
            ->where('business_id', auth()->user()?->business_id);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageTeam::route('/'),
        ];
    }
}
