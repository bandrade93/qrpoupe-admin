<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use App\Models\PriceAlert;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $pendingProducts = Product::whereNull('name')->count();

        return [
            Stat::make('Usuários', User::count())
                ->description('Total cadastrados')
                ->color('success'),

            Stat::make('Lojas', Store::count())
                ->description('Total de lojas')
                ->color('info'),

            Stat::make('Produtos', Product::count())
                ->description('Total de produtos')
                ->color('primary'),

            Stat::make('Alertas ativos', PriceAlert::where('active', true)->count())
                ->description('Alertas de preço ativos')
                ->color('warning'),

            Stat::make('Notas Fiscais', Invoice::count())
                ->description(Invoice::where('status', 'done')->count() . ' concluídas')
                ->color('success'),

            Stat::make('Produtos sem nome', $pendingProducts)
                ->description('Pendentes de enriquecimento')
                ->color($pendingProducts > 0 ? 'danger' : 'success'),
        ];
    }
}
