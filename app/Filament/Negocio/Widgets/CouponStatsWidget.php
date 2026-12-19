<?php

namespace App\Filament\Negocio\Widgets;

use App\Filament\Concerns\DisablesWidgetPolling;
use App\Models\Coupon;
use App\Models\Redemption;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CouponStatsWidget extends StatsOverviewWidget
{
    use DisablesWidgetPolling;

    protected static ?int $sort = 2;

    protected ?string $heading = 'Resumen de hoy';

    protected ?string $description = 'Indicadores clave con tendencia de los últimos 14 días.';

    protected int|string|array $columnSpan = ['default' => 'full', 'md' => 'full', 'lg' => 'full', 'xl' => 'full'];

    protected function getStats(): array
    {
        $businessId = auth()->user()?->business_id;

        if (! $businessId) {
            return [];
        }

        $active = Coupon::query()
            ->where('business_id', $businessId)
            ->where('status', 'active')
            ->whereNull('force_expired_at')
            ->whereDate('expires_at', '>=', now())
            ->count();

        $redemptions = Redemption::query()
            ->where('business_id', $businessId)
            ->count();

        $month = Redemption::query()
            ->where('business_id', $businessId)
            ->where('redeemed_at', '>=', now()->startOfMonth())
            ->count();

        $prevMonth = Redemption::query()
            ->where('business_id', $businessId)
            ->whereBetween('redeemed_at', [
                now()->subMonth()->startOfMonth(),
                now()->subMonth()->endOfMonth(),
            ])
            ->count();

        $delta = $month - $prevMonth;
        $deltaPct = $prevMonth > 0
            ? (int) round(($delta / $prevMonth) * 100)
            : ($month > 0 ? 100 : 0);

        $remaining = (int) Coupon::query()
            ->where('business_id', $businessId)
            ->where('status', 'active')
            ->whereNull('force_expired_at')
            ->selectRaw('COALESCE(SUM(CASE WHEN max_redemptions > redemptions_count THEN max_redemptions - redemptions_count ELSE 0 END), 0) as remaining')
            ->value('remaining');

        $expiring = Coupon::query()
            ->where('business_id', $businessId)
            ->where('status', 'active')
            ->whereNull('force_expired_at')
            ->whereBetween('expires_at', [now()->toDateString(), now()->addDays(7)->toDateString()])
            ->count();

        $spark = $this->dailyRedemptionSparkline($businessId);

        return [
            Stat::make('Cupones activos', (string) $active)
                ->description('Publicados y vigentes')
                ->descriptionIcon(Heroicon::OutlinedTicket)
                ->descriptionColor('primary')
                ->icon(Heroicon::OutlinedTicket)
                ->color('primary')
                ->chart($spark)
                ->chartColor('primary')
                ->url('/negocio/coupons?tableFilters[status][value]=active'),
            Stat::make('Canjes este mes', (string) $month)
                ->description(
                    ($delta >= 0 ? '+' : '').$delta.' ('.$deltaPct.'%) vs mes anterior'
                )
                ->descriptionIcon($delta >= 0 ? Heroicon::OutlinedArrowTrendingUp : Heroicon::OutlinedArrowTrendingDown)
                ->descriptionColor($delta >= 0 ? 'success' : 'danger')
                ->icon(Heroicon::OutlinedCheckBadge)
                ->color($delta >= 0 ? 'success' : 'danger')
                ->chart($spark)
                ->chartColor($delta >= 0 ? 'success' : 'danger')
                ->url('/negocio/redemptions'),
            Stat::make('Canjes totales', (string) $redemptions)
                ->description($remaining.' canjes restantes disponibles')
                ->descriptionIcon(Heroicon::OutlinedChartBar)
                ->descriptionColor('info')
                ->icon(Heroicon::OutlinedChartBar)
                ->color('info')
                ->chart($spark)
                ->chartColor('info'),
            Stat::make('Por vencer', (string) $expiring)
                ->description('Caducan en los próximos 7 días')
                ->descriptionIcon(Heroicon::OutlinedClock)
                ->descriptionColor($expiring > 0 ? 'warning' : 'gray')
                ->icon(Heroicon::OutlinedClock)
                ->color($expiring > 0 ? 'warning' : 'gray')
                ->chart($expiring > 0 ? [1, 2, 2, 3, 4, 3, $expiring] : [0, 0, 0, 0, 0, 0, 0])
                ->chartColor($expiring > 0 ? 'warning' : 'gray'),
        ];
    }

    /**
     * @return list<int>
     */
    protected function dailyRedemptionSparkline(int $businessId): array
    {
        $start = now()->subDays(13)->startOfDay();

        $counts = Redemption::query()
            ->where('business_id', $businessId)
            ->where('redeemed_at', '>=', $start)
            ->selectRaw('DATE(redeemed_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $values = [];

        for ($i = 0; $i < 14; $i++) {
            $key = $start->copy()->addDays($i)->toDateString();
            $values[] = (int) ($counts[$key] ?? 0);
        }

        // Avoid a flat zero chart looking broken — nudge with a subtle baseline when empty.
        if (array_sum($values) === 0) {
            return [0, 0, 0, 1, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0];
        }

        return $values;
    }
}
