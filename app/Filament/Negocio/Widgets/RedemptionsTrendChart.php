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

    protected int|string|array $columnSpan = ['default' => 'full', 'md' => 'full', 'lg' => 'full', 'xl' => 'full'];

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
                    'borderColor' => '#BE123C',
                    'backgroundColor' => 'rgba(225, 29, 72, 0.16)',
                    'fill' => 'origin',
                    'tension' => 0.4,
                    'pointRadius' => 4,
                    'pointHoverRadius' => 6,
                    'pointBackgroundColor' => '#FFFFFF',
                    'pointBorderColor' => '#BE123C',
                    'pointBorderWidth' => 2.5,
                    'borderWidth' => 3,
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
                'tooltip' => [
                    'backgroundColor' => '#111827',
                    'titleColor' => '#F9FAFB',
                    'bodyColor' => '#F9FAFB',
                    'padding' => 10,
                    'cornerRadius' => 10,
                    'displayColors' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                        'color' => '#4B5563',
                        'font' => [
                            'weight' => '600',
                            'size' => 11,
                        ],
                    ],
                    'grid' => [
                        'color' => 'rgba(107, 114, 128, 0.18)',
                        'drawBorder' => false,
                    ],
                    'border' => [
                        'display' => false,
                    ],
                ],
                'x' => [
                    'ticks' => [
                        'color' => '#374151',
                        'font' => [
                            'weight' => '650',
                            'size' => 11,
                        ],
                        'maxRotation' => 0,
                    ],
                    'grid' => [
                        'display' => false,
                    ],
                    'border' => [
                        'display' => false,
                    ],
                ],
            ],
        ];
    }
}
