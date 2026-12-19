<?php

namespace App\Filament\Negocio\Widgets;

use App\Filament\Negocio\Resources\Coupons\CouponResource;
use App\Models\Coupon;
use App\Models\Redemption;
use Filament\Widgets\Widget;

class NegocioOverviewWidget extends Widget
{
    protected string $view = 'filament.negocio.widgets.overview';

    protected int|string|array $columnSpan = ['default' => 'full', 'md' => 'full', 'lg' => 'full', 'xl' => 'full'];

    protected static ?int $sort = 2;

    /**
     * @return array{
     *   active: int,
     *   month: int,
     *   prevMonth: int,
     *   deltaPct: int,
     *   total: int,
     *   remaining: int,
     *   expiring: int,
     *   weekBars: list<array{label: string, value: int, peak: bool}>,
     *   spark: list<int>,
     *   sparkMax: int,
     *   channels: list<array{label: string, value: int, color: string}>,
     *   channelTotal: int,
     *   createUrl: ?string
     * }
     */
    public function getOverview(): array
    {
        $businessId = auth()->user()?->business_id;

        if (! $businessId) {
            return $this->emptyOverview();
        }

        $active = Coupon::query()
            ->where('business_id', $businessId)
            ->where('status', 'active')
            ->whereNull('force_expired_at')
            ->whereDate('expires_at', '>=', now())
            ->count();

        $total = Redemption::query()->where('business_id', $businessId)->count();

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

        $weekBars = $this->weekBars($businessId);
        $spark = $this->dailySpark($businessId);
        $sparkMax = max(1, ...$spark);
        $channels = $this->channelBreakdown($businessId);
        $channelTotal = max(1, array_sum(array_column($channels, 'value')));

        return [
            'active' => $active,
            'month' => $month,
            'prevMonth' => $prevMonth,
            'deltaPct' => $deltaPct,
            'total' => $total,
            'remaining' => $remaining,
            'expiring' => $expiring,
            'weekBars' => $weekBars,
            'spark' => $spark,
            'sparkLabels' => $this->sparkLabels(),
            'sparkMax' => $sparkMax,
            'channels' => $channels,
            'channelTotal' => $channelTotal,
            'createUrl' => CouponResource::canCreate() ? CouponResource::getUrl('create') : null,
        ];
    }

    /**
     * @return list<array{label: string, value: int, peak: bool}>
     */
    protected function weekBars(int $businessId): array
    {
        $start = now()->startOfWeek();
        $counts = Redemption::query()
            ->where('business_id', $businessId)
            ->where('redeemed_at', '>=', $start)
            ->selectRaw('DATE(redeemed_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $labels = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
        $values = [];

        for ($i = 0; $i < 7; $i++) {
            $key = $start->copy()->addDays($i)->toDateString();
            $values[] = (int) ($counts[$key] ?? 0);
        }

        $peak = max($values ?: [0]);

        return collect($labels)->map(fn (string $label, int $i) => [
            'label' => $label,
            'value' => $values[$i],
            'peak' => $peak > 0 && $values[$i] === $peak,
        ])->all();
    }

    /**
     * @return list<int>
     */
    protected function dailySpark(int $businessId): array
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

        return $values;
    }

    /**
     * @return list<string>
     */
    protected function sparkLabels(): array
    {
        $start = now()->subDays(13)->startOfDay();

        return collect(range(0, 13))
            ->map(fn (int $i): string => $start->copy()->addDays($i)->translatedFormat('d M'))
            ->all();
    }

    /**
     * @return list<array{label: string, value: int, color: string}>
     */
    protected function channelBreakdown(int $businessId): array
    {
        $rows = Redemption::query()
            ->where('business_id', $businessId)
            ->selectRaw('source, COUNT(*) as total')
            ->groupBy('source')
            ->pluck('total', 'source');

        $map = [
            'qr' => ['QR', '#e11d48'],
            'in_store' => ['Tienda', '#0f766e'],
            'online' => ['Online', '#0284c7'],
            'whatsapp' => ['WhatsApp', '#d97706'],
        ];

        $out = [];
        foreach ($map as $key => [$label, $color]) {
            $out[] = [
                'label' => $label,
                'value' => (int) ($rows[$key] ?? 0),
                'color' => $color,
            ];
        }

        if (array_sum(array_column($out, 'value')) === 0) {
            return [
                ['label' => 'QR', 'value' => 0, 'color' => '#e11d48'],
                ['label' => 'Tienda', 'value' => 0, 'color' => '#0f766e'],
                ['label' => 'Online', 'value' => 0, 'color' => '#0284c7'],
                ['label' => 'Otros', 'value' => 0, 'color' => '#94a3b8'],
            ];
        }

        return $out;
    }

    /**
     * @return array<string, mixed>
     */
    protected function emptyOverview(): array
    {
        return [
            'active' => 0,
            'month' => 0,
            'prevMonth' => 0,
            'deltaPct' => 0,
            'total' => 0,
            'remaining' => 0,
            'expiring' => 0,
            'weekBars' => collect(['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'])
                ->map(fn ($l) => ['label' => $l, 'value' => 0, 'peak' => false])
                ->all(),
            'spark' => array_fill(0, 14, 0),
            'sparkLabels' => $this->sparkLabels(),
            'sparkMax' => 1,
            'channels' => [
                ['label' => 'QR', 'value' => 0, 'color' => '#e11d48'],
                ['label' => 'Tienda', 'value' => 0, 'color' => '#0f766e'],
                ['label' => 'Online', 'value' => 0, 'color' => '#0284c7'],
                ['label' => 'Otros', 'value' => 0, 'color' => '#94a3b8'],
            ],
            'channelTotal' => 1,
            'createUrl' => null,
        ];
    }
}
