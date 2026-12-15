<?php

namespace App\Filament\Resources\PriceAlertResource\Pages;

use App\Filament\Resources\PriceAlertResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewPriceAlert extends ViewRecord
{
    protected static string $resource = PriceAlertResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('voltar')
                ->label('Voltar')
                ->url($this->getResource()::getUrl('index'))
                ->color('gray')
                ->icon('heroicon-o-arrow-left'),
        ];
    }
}
