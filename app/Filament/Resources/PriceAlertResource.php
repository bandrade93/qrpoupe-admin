<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PriceAlertResource\Pages;
use App\Models\PriceAlert;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class PriceAlertResource extends Resource
{
    protected static ?string $model = PriceAlert::class;

    protected static \BackedEnum|string|null $navigationIcon = Heroicon::OutlinedBell;

    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Alertas de Preço';
    protected static ?string $modelLabel = 'Alerta';
    protected static ?string $pluralModelLabel = 'Alertas de Preço';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Alerta')
                ->columns(2)
                ->schema([
                    TextEntry::make('user.name')->label('Usuário'),
                    TextEntry::make('user.email')->label('E-mail'),
                    TextEntry::make('product.name')
                        ->label('Produto')
                        ->placeholder(fn ($record) => $record->product?->name_fallback ?? '—'),
                    TextEntry::make('product.ean')->label('EAN'),
                    TextEntry::make('target_price')->label('Preço Alvo')->money('BRL'),
                    TextEntry::make('radius_km')->label('Raio (km)'),
                    TextEntry::make('active')
                        ->label('Ativo')
                        ->badge()
                        ->formatStateUsing(fn (bool $state): string => $state ? 'Ativo' : 'Inativo')
                        ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                    TextEntry::make('last_sent_at')
                        ->label('Último Envio')
                        ->dateTime('d/m/Y H:i')
                        ->placeholder('Nunca enviado'),
                    TextEntry::make('created_at')->label('Criado em')->dateTime('d/m/Y H:i'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Usuário')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('product.name')
                    ->label('Produto')
                    ->placeholder(fn ($record) => $record->product?->name_fallback ?? '—')
                    ->searchable(),

                TextColumn::make('target_price')
                    ->label('Preço Alvo')
                    ->money('BRL')
                    ->sortable(),

                TextColumn::make('radius_km')
                    ->label('Raio (km)'),

                IconColumn::make('active')
                    ->label('Ativo')
                    ->boolean(),

                TextColumn::make('last_sent_at')
                    ->label('Último Envio')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('—')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])

            ->filters([
                TernaryFilter::make('active')
                    ->label('Ativo')
                    ->trueLabel('Apenas ativos')
                    ->falseLabel('Apenas inativos'),
            ])

            ->actions([
                ViewAction::make(),
            ])

            ->defaultSort('created_at', 'desc')
            ->recordUrl(null);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPriceAlerts::route('/'),
            'view'  => Pages\ViewPriceAlert::route('/{record}'),
        ];
    }
}
