<?php

namespace App\Filament\Negocio\Pages;

use App\Filament\Negocio\Widgets\BusinessStatusWidget;
use App\Filament\Negocio\Widgets\ExpiringCouponsWidget;
use App\Filament\Negocio\Widgets\NegocioOverviewWidget;
use App\Filament\Negocio\Widgets\RecentRedemptionsWidget;
use App\Filament\Negocio\Widgets\RedemptionsTrendChart;
use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;

class Dashboard extends BaseDashboard
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::Home;

    protected static ?string $navigationLabel = 'Inicio';

    protected static ?string $title = 'Inicio';

    protected ?string $heading = 'Mostrador';

    protected ?string $subheading = 'Canjes, cupones vigentes y lo que vence esta semana.';

    public static function shouldRegisterNavigation(): bool
    {
        return ! auth()->user()?->isCollaborator();
    }

    public function mount(): void
    {
        if (auth()->user()?->isCollaborator()) {
            $this->redirect(CanjearCupon::getUrl());
        }
    }

    public function getWidgets(): array
    {
        return [
            BusinessStatusWidget::class,
            NegocioOverviewWidget::class,
            RedemptionsTrendChart::class,
            ExpiringCouponsWidget::class,
            RecentRedemptionsWidget::class,
        ];
    }

    /**
     * @return int | array<string, int | null>
     */
    public function getColumns(): int|array
    {
        return [
            'md' => 2,
            'xl' => 2,
        ];
    }
}
