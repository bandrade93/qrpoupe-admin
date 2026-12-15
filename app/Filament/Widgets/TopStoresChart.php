<?php

namespace App\Filament\Widgets;

use App\Models\Store;
use Filament\Widgets\ChartWidget;

class TopStoresChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Top 10 Lojas — Notas Fiscais Processadas';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y', // barras horizontais
            'plugins' => [
                'legend' => ['display' => false],
            ],
            'scales' => [
                'x' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]],
            ],
        ];
    }

    protected function getData(): array
    {
        $stores = Store::query()
            ->withCount('invoices')
            ->orderByDesc('invoices_count')
            ->limit(10)
            ->get();

        return [
            'datasets' => [
                [
                    'label'           => 'Notas Fiscais',
                    'data'            => $stores->pluck('invoices_count')->toArray(),
                    'backgroundColor' => '#2D7A4F',
                ],
            ],
            'labels' => $stores->map(fn ($s) => ucwords(mb_strtolower($s->name)))->toArray(),
        ];
    }
}
