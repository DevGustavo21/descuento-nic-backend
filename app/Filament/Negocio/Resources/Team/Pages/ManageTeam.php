<?php

namespace App\Filament\Negocio\Resources\Team\Pages;

use App\Filament\Negocio\Resources\Team\TeamResource;
use App\Models\Business;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Components\View as SchemaView;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class ManageTeam extends ManageRecords
{
    protected static string $resource = TeamResource::class;

    public function getTitle(): string|Htmlable
    {
        return 'Equipo';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'Tus colaboradores entran con un PIN de 4 dígitos y solo pueden canjear cupones.';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('rotateCode')
                ->label('Cambiar link de acceso')
                ->icon(Heroicon::OutlinedArrowPath)
                ->color('gray')
                ->outlined()
                ->requiresConfirmation()
                ->modalHeading('¿Cambiar el link de acceso?')
                ->modalDescription('El link actual deja de funcionar. Tus colaboradores van a necesitar el nuevo para entrar.')
                ->modalSubmitActionLabel('Cambiar link')
                ->action(function (): void {
                    $this->business()->forceFill(['team_code' => Business::generateTeamCode()])->save();

                    Notification::make()
                        ->title('Link actualizado')
                        ->body('Compartí el nuevo link con tu equipo.')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            SchemaView::make('filament.negocio.team-access')
                ->viewData(fn (): array => [
                    'business' => $this->business()->fresh(),
                ]),
            EmbeddedTable::make(),
        ]);
    }

    protected function business(): Business
    {
        return auth()->user()->business;
    }
}
