<?php

namespace App\Filament\Admin\Pages;

use App\Filament\Admin\Widgets\AdminStatsOverview;
use App\Filament\Admin\Widgets\ExpiringCouponsWidget;
use App\Filament\Admin\Widgets\PendingBusinessesWidget;
use App\Filament\Admin\Widgets\WelcomeWidget;
use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;

class Dashboard extends BaseDashboard
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::Home;

    protected static ?string $navigationLabel = 'Inicio';

    protected static ?string $title = 'Inicio';

    protected ?string $heading = 'Sala de control';

    protected ?string $subheading = 'Moderá negocios, cupones y canjes de todo el catálogo.';

    public function getWidgets(): array
    {
        return [
            WelcomeWidget::class,
            AdminStatsOverview::class,
            PendingBusinessesWidget::class,
            ExpiringCouponsWidget::class,
        ];
    }
}
