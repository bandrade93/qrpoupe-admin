<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class InvoicesChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Notas Fiscais — últimos 30 dias';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $days = collect(range(29, 0))->map(fn ($i) => Carbon::today()->subDays($i));

        $invoices = Invoice::query()
            ->where('created_at', '>=', Carbon::today()->subDays(29)->startOfDay())
            ->get()
            ->groupBy(fn ($i) => Carbon::parse($i->created_at)->format('d/m'));

        $labels = $days->map(fn ($d) => $d->format('d/m'))->toArray();

        $done       = $days->map(fn ($d) => $invoices->get($d->format('d/m'), collect())->where('status', 'done')->count())->toArray();
        $processing = $days->map(fn ($d) => $invoices->get($d->format('d/m'), collect())->where('status', 'processing')->count())->toArray();
        $error      = $days->map(fn ($d) => $invoices->get($d->format('d/m'), collect())->where('status', 'error')->count())->toArray();
        $duplicate  = $days->map(fn ($d) => $invoices->get($d->format('d/m'), collect())->where('status', 'duplicate')->count())->toArray();

        return [
            'datasets' => [
                [
                    'label'           => 'Concluídas',
                    'data'            => $done,
                    'backgroundColor' => '#2D7A4F',
                ],
                [
                    'label'           => 'Processando',
                    'data'            => $processing,
                    'backgroundColor' => '#F59E0B',
                ],
                [
                    'label'           => 'Erro',
                    'data'            => $error,
                    'backgroundColor' => '#EF4444',
                ],
                [
                    'label'           => 'Duplicadas',
                    'data'            => $duplicate,
                    'backgroundColor' => '#9CA3AF',
                ],
            ],
            'labels' => $labels,
        ];
    }
}
