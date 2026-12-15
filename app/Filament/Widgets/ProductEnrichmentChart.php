<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\ChartWidget;

class ProductEnrichmentChart extends ChartWidget
{
    protected static ?int $sort = 4;

    protected ?string $heading = 'Produtos — Status de Enriquecimento';

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['position' => 'bottom'],
            ],
        ];
    }

    protected function getData(): array
    {
        $comNomeComImagem    = Product::whereNotNull('name')->whereNotNull('image_url')->count();
        $comNomeSemImagem    = Product::whereNotNull('name')->whereNull('image_url')->count();
        $semNomeComImagem    = Product::whereNull('name')->whereNotNull('image_url')->count();
        $semNomeSemImagem    = Product::whereNull('name')->whereNull('image_url')->count();

        return [
            'datasets' => [
                [
                    'data' => [
                        $comNomeComImagem,
                        $comNomeSemImagem,
                        $semNomeComImagem,
                        $semNomeSemImagem,
                    ],
                    'backgroundColor' => [
                        '#2D7A4F', // com nome + com imagem (completo)
                        '#86EFAC', // com nome + sem imagem
                        '#FCD34D', // sem nome + com imagem
                        '#EF4444', // sem nome + sem imagem (não enriquecido)
                    ],
                ],
            ],
            'labels' => [
                'Com nome e imagem',
                'Com nome, sem imagem',
                'Sem nome, com imagem',
                'Sem nome e sem imagem',
            ],
        ];
    }
}
