<?php

namespace App\Filament\Negocio\Widgets;

use App\Filament\Concerns\DisablesWidgetPolling;
use App\Models\Redemption;
use Filament\Widgets\ChartWidget;

class MonthComparisonChart extends ChartWidget
{
    use DisablesWidgetPolling;

    protected static ?int $sort = 5;

    protected ?string $heading = 'Este mes vs mes anterior';

    protected ?string $description = 'Canjes acumulados por semana para ver la diferencia.';

    protected ?string $maxHeight = '260px';

    protected int|string|array $columnSpan = [
        'md' => 1,
        'xl' => 1,
    ];

    protected function getType(): string
    {
        return 'bar';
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

        $current = $this->weeklyBuckets(
            $businessId,
            now()->startOfMonth(),
            now()->endOfMonth(),
        );
        $previous = $this->weeklyBuckets(
            $businessId,
            now()->subMonth()->startOfMonth(),
            now()->subMonth()->endOfMonth(),
        );

        $weeks = max(count($current), count($previous), 4);
        $labels = [];
        $currentValues = [];
        $previousValues = [];

        for ($i = 0; $i < $weeks; $i++) {
            $labels[] = 'Sem ' . ($i + 1);
            $currentValues[] = $current[$i] ?? 0;
            $previousValues[] = $previous[$i] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => now()->translatedFormat('M Y'),
                    'data' => $currentValues,
                    'backgroundColor' => '#E11D48',
                    'borderRadius' => 8,
                    'maxBarThickness' => 28,
                ],
                [
                    'label' => now()->subMonth()->translatedFormat('M Y'),
                    'data' => $previousValues,
                    'backgroundColor' => '#94A3B8',
                    'borderRadius' => 8,
                    'maxBarThickness' => 28,
                ],
            ],
            'labels' => $labels,
        ];
    }

    /**
     * @return list<int>
     */
    protected function weeklyBuckets(int $businessId, $start, $end): array
    {
        $rows = Redemption::query()
            ->where('business_id', $businessId)
            ->whereBetween('redeemed_at', [$start, $end])
            ->get(['redeemed_at']);

        $buckets = array_fill(0, 5, 0);

        foreach ($rows as $row) {
            $weekIndex = min(4, (int) floor(($row->redeemed_at->day - 1) / 7));
            $buckets[$weekIndex]++;
        }

        return $buckets;
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                    'labels' => [
                        'usePointStyle' => true,
                        'padding' => 14,
                    ],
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
