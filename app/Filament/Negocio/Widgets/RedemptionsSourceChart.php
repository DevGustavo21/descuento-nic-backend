<?php

namespace App\Filament\Negocio\Widgets;

use App\Filament\Concerns\DisablesWidgetPolling;
use App\Models\Redemption;
use Filament\Widgets\ChartWidget;

class RedemptionsSourceChart extends ChartWidget
{
    use DisablesWidgetPolling;

    protected static ?int $sort = 4;

    protected ?string $heading = 'Canjes por canal';

    protected ?string $description = 'De dónde vienen tus canjes (QR, tienda, online).';

    protected ?string $maxHeight = '260px';

    protected int|string|array $columnSpan = [
        'md' => 1,
        'xl' => 1,
    ];

    protected function getType(): string
    {
        return 'doughnut';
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

        $rows = Redemption::query()
            ->where('business_id', $businessId)
            ->selectRaw('source, COUNT(*) as total')
            ->groupBy('source')
            ->pluck('total', 'source');

        $order = ['qr' => 'QR', 'in_store' => 'Tienda', 'online' => 'Online'];
        $labels = [];
        $values = [];
        $colors = ['#E11D48', '#0F766E', '#0284C7', '#D97706'];

        foreach ($order as $key => $label) {
            if (! $rows->has($key)) {
                continue;
            }
            $labels[] = $label;
            $values[] = (int) $rows[$key];
        }

        foreach ($rows as $key => $total) {
            if (isset($order[$key])) {
                continue;
            }
            $labels[] = ucfirst((string) $key);
            $values[] = (int) $total;
        }

        if ($values === []) {
            $labels = ['Sin canjes'];
            $values = [1];
            $colors = ['#E2E8F0'];
        }

        return [
            'datasets' => [
                [
                    'data' => $values,
                    'backgroundColor' => array_slice($colors, 0, count($values)),
                    'borderWidth' => 0,
                    'hoverOffset' => 6,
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
                    'position' => 'bottom',
                    'labels' => [
                        'usePointStyle' => true,
                        'padding' => 16,
                    ],
                ],
            ],
            'cutout' => '62%',
        ];
    }
}
