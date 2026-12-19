<?php

namespace App\Filament\Pages\Auth;

use Filament\Actions\Action;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View as SchemaView;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Storage;
use SensitiveParameter;

class EditProfile extends BaseEditProfile
{
    public function getTitle(): string|Htmlable
    {
        return 'Mi perfil';
    }

    public static function getLabel(): string
    {
        return 'Mi perfil';
    }

    public function mount(): void
    {
        if ($this->getUser()->isCollaborator()) {
            $this->redirect(url('/negocio/canjear'));

            return;
        }

        parent::mount();
    }

    public function defaultForm(Schema $schema): Schema
    {
        return parent::defaultForm($schema)->inlineLabel(false);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Datos personales')
                ->description('Así te ven los demás administradores y el equipo.')
                ->columns(['default' => 1, 'lg' => 3])
                ->schema([
                    Group::make([
                        SchemaView::make('filament.forms.avatar-preview')
                            ->viewData(fn (): array => [
                                'url' => $this->getUser()->getFilamentAvatarUrl(),
                                'name' => $this->getUser()->getFilamentName(),
                            ]),
                        $this->getAvatarFormComponent(),
                    ])->columnSpan(['default' => 1, 'lg' => 1]),
                    Grid::make(['default' => 1, 'md' => 2])
                        ->columnSpan(['default' => 1, 'lg' => 2])
                        ->schema([
                            $this->getNameFormComponent()
                                ->label('Nombre completo')
                                ->columnSpanFull(),
                            $this->getEmailFormComponent()
                                ->label('Correo electrónico'),
                            $this->getPhoneFormComponent(),
                        ]),
                ]),
            Section::make('Cambiar contraseña')
                ->description('Dejá estos campos vacíos si no querés cambiarla. Si la cambiás, te pedimos la actual.')
                ->columns(['default' => 1, 'md' => 3])
                ->schema([
                    $this->getPasswordFormComponent()
                        ->label('Nueva contraseña'),
                    $this->getPasswordConfirmationFormComponent()
                        ->label('Confirmar nueva contraseña'),
                    $this->getCurrentPasswordFormComponent()
                        ->label('Contraseña actual'),
                ]),
        ]);
    }

    protected function getAvatarFormComponent(): Component
    {
        return FileUpload::make('avatar_path')
            ->label('Cambiar foto')
            ->image()
            ->disk('public')
            ->directory('avatars')
            ->visibility('public')
            ->imageEditor()
            ->imageEditorAspectRatios(['1:1'])
            ->imageResizeMode('cover')
            ->imageCropAspectRatio('1:1')
            ->imageResizeTargetWidth('400')
            ->imageResizeTargetHeight('400')
            ->maxSize(2048)
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->helperText('JPG, PNG o WebP · máx. 2 MB.')
            ->deleteUploadedFileUsing(function (?string $file): void {
                if (filled($file) && Storage::disk('public')->exists($file)) {
                    Storage::disk('public')->delete($file);
                }
            });
    }

    protected function getPhoneFormComponent(): Component
    {
        return TextInput::make('phone')
            ->label('Teléfono')
            ->tel()
            ->maxLength(30)
            ->placeholder('+505 8888 0000');
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Avoid hydrating FilePond with the stored path (known endless-spinner bug).
        unset($data['avatar_path']);

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(#[SensitiveParameter] array $data): array
    {
        if (! array_key_exists('avatar_path', $data) || blank($data['avatar_path'])) {
            unset($data['avatar_path']);
        } else {
            $previous = $this->getUser()->getAttribute('avatar_path');
            if (filled($previous) && $previous !== $data['avatar_path'] && Storage::disk('public')->exists($previous)) {
                Storage::disk('public')->delete($previous);
            }
        }

        return parent::mutateFormDataBeforeSave($data);
    }

    protected function getSaveFormAction(): Action
    {
        return parent::getSaveFormAction()
            ->label('Guardar cambios')
            ->color('primary');
    }

    protected function getCancelFormAction(): Action
    {
        return parent::getCancelFormAction()
            ->label('Volver')
            ->color('gray')
            ->outlined();
    }
}
