<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvoiceResource\Pages;
use App\Models\Invoice;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static \BackedEnum|string|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?int $navigationSort = 6;
    protected static ?string $navigationLabel = 'Notas Fiscais';
    protected static ?string $modelLabel = 'Nota Fiscal';
    protected static ?string $pluralModelLabel = 'Notas Fiscais';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Nota Fiscal')
                ->columns(3)
                ->schema([
                    TextEntry::make('user.name')->label('Usuário'),
                    TextEntry::make('store.name')->label('Loja'),
                    TextEntry::make('purchase_date')->label('Data da Compra')->date('d/m/Y'),
                    TextEntry::make('total_value')->label('Valor Total')->money('BRL'),
                    TextEntry::make('status')
                        ->label('Status')
                        ->badge()
                        ->color(fn (string $state): string => match ($state) {
                            'done'       => 'success',
                            'processing' => 'warning',
                            'error'      => 'danger',
                            'duplicate'  => 'gray',
                            default      => 'gray',
                        })
                        ->formatStateUsing(fn (string $state): string => match ($state) {
                            'done'       => 'Concluída',
                            'processing' => 'Processando',
                            'error'      => 'Erro',
                            'duplicate'  => 'Duplicada',
                            default      => $state,
                        }),
                    TextEntry::make('items_total')->label('Total de Itens'),
                    TextEntry::make('items_imported')->label('Importados'),
                    TextEntry::make('items_ignored')->label('Ignorados'),
                    TextEntry::make('nfe_key')->label('Chave NF-e')->columnSpanFull()->copyable(),
                    TextEntry::make('error_message')
                        ->label('Mensagem de Erro')
                        ->columnSpanFull()
                        ->visible(fn ($record) => filled($record->error_message)),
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

                TextColumn::make('store.name')
                    ->label('Loja')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('purchase_date')
                    ->label('Data da Compra')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('total_value')
                    ->label('Valor Total')
                    ->money('BRL')
                    ->sortable(),

                TextColumn::make('items_total')
                    ->label('Itens')
                    ->alignCenter(),

                TextColumn::make('items_imported')
                    ->label('Importados')
                    ->alignCenter(),

                TextColumn::make('items_ignored')
                    ->label('Ignorados')
                    ->alignCenter(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'done'        => 'success',
                        'processing'  => 'warning',
                        'error'       => 'danger',
                        'duplicate'   => 'gray',
                        default       => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'done'        => 'Concluída',
                        'processing'  => 'Processando',
                        'error'       => 'Erro',
                        'duplicate'   => 'Duplicada',
                        default       => $state,
                    }),

                TextColumn::make('created_at')
                    ->label('Recebida em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])

            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'done'       => 'Concluída',
                        'processing' => 'Processando',
                        'error'      => 'Erro',
                        'duplicate'  => 'Duplicada',
                    ]),
            ])

            ->actions([
                ViewAction::make(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordUrl(null);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Resources\InvoiceResource\RelationManagers\PricesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvoices::route('/'),
            'view'  => Pages\ViewInvoice::route('/{record}'),
        ];
    }
}
