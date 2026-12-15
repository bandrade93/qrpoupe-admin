<?php

namespace App\Filament\Resources\InvoiceResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PricesRelationManager extends RelationManager
{
    protected static string $relationship = 'prices';

    protected static ?string $title = 'Itens da Nota';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('product.name')
                    ->label('Produto')
                    ->placeholder(fn ($record) => $record->product?->name_fallback ?? '—')
                    ->searchable(),

                TextColumn::make('product.ean')
                    ->label('EAN'),

                TextColumn::make('quantity')
                    ->label('Qtd.')
                    ->alignCenter(),

                TextColumn::make('unit_price')
                    ->label('Preço Unit.')
                    ->money('BRL'),

                TextColumn::make('price')
                    ->label('Total')
                    ->money('BRL'),
            ])
            ->recordUrl(null);
    }
}
