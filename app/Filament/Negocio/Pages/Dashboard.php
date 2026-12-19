<?php

namespace App\Filament\Negocio\Pages;

use App\Filament\Negocio\Widgets\BusinessStatusWidget;
use App\Filament\Negocio\Widgets\CouponStatsWidget;
use App\Filament\Negocio\Widgets\ExpiringCouponsWidget;
use App\Filament\Negocio\Widgets\MonthComparisonChart;
use App\Filament\Negocio\Widgets\RecentRedemptionsWidget;
use App\Filament\Negocio\Widgets\RedemptionsSourceChart;
use App\Filament\Negocio\Widgets\RedemptionsTrendChart;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Inicio';

    protected static ?string $title = 'Inicio';

    protected ?string $heading = 'Panel del negocio';

    protected ?string $subheading = 'Métricas, tendencia de canjes y estado de tus cupones.';

    public function getWidgets(): array
    {
        return [
            BusinessStatusWidget::class,
            CouponStatsWidget::class,
            RedemptionsTrendChart::class,
            RedemptionsSourceChart::class,
            MonthComparisonChart::class,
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
