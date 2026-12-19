<?php

namespace App\Filament\Negocio\Widgets;

use App\Filament\Concerns\DisablesWidgetPolling;
use App\Models\Redemption;
use Filament\Widgets\ChartWidget;

class RedemptionsTrendChart extends ChartWidget
{
    use DisablesWidgetPolling;

    protected static ?int $sort = 3;

    protected ?string $heading = 'Canjes últimos 14 días';

    protected ?string $description = 'Compará el ritmo día a día de tu negocio.';

    protected ?string $maxHeight = '260px';

    protected int|string|array $columnSpan = [
        'md' => 2,
        'xl' => 2,
    ];

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $businessId = auth()->user()?->business_id;

        if (! $businessId) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        $start = now()->subDays(13)->startOfDay();
        $end = now()->endOfDay();

        $counts = Redemption::query()
            ->where('business_id', $businessId)
            ->whereBetween('redeemed_at', [$start, $end])
            ->selectRaw('DATE(redeemed_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $labels = [];
        $values = [];

        for ($i = 0; $i < 14; $i++) {
            $day = $start->copy()->addDays($i);
            $key = $day->toDateString();
            $labels[] = $day->translatedFormat('d M');
            $values[] = (int) ($counts[$key] ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Canjes',
                    'data' => $values,
                    'borderColor' => '#E11D48',
                    'backgroundColor' => 'rgba(225, 29, 72, 0.12)',
                    'fill' => true,
                    'tension' => 0.35,
                    'pointRadius' => 3,
                    'pointBackgroundColor' => '#E11D48',
                    'borderWidth' => 2.5,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                    'grid' => [
                        'color' => 'rgba(148, 163, 184, 0.25)',
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
        ];
    }
}
