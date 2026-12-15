<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StoreResource\Pages;
use App\Models\Store;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\EditAction;

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class StoreResource extends Resource
{
    protected static ?string $model = Store::class;

    protected static \BackedEnum|string|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;

    protected static ?int $navigationSort = 4;
    protected static ?string $navigationLabel = 'Lojas';
    protected static ?string $modelLabel = 'Loja';
    protected static ?string $pluralModelLabel = 'Lojas';

    /**
     * FORMULÁRIO DE CRIAÇÃO/EDIÇÃO
     * Define os campos que aparecem no formulário ao editar uma loja.
     */
    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nome')
                ->required()
                ->maxLength(300),

            TextInput::make('cnpj')
                ->label('CNPJ')
                ->required()
                ->maxLength(14),

            TextInput::make('address')
                ->label('Endereço')
                ->maxLength(500),

            TextInput::make('city')
                ->label('Cidade')
                ->maxLength(100),

            TextInput::make('state')
                ->label('Estado (UF)')
                ->maxLength(2),

            TextInput::make('zip_code')
                ->label('CEP')
                ->maxLength(8),

            TextInput::make('cnae')
                ->label('CNAE')
                ->maxLength(7),

            TextInput::make('lat')
                ->label('Latitude')
                ->numeric(),

            TextInput::make('lng')
                ->label('Longitude')
                ->numeric(),

            Placeholder::make('logo_preview')
                ->label('Logo Atual')
                ->content(function ($record) {
                    $url = $record?->logo_url;
                    if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
                        return 'Nenhum logo cadastrado';
                    }
                    return new \Illuminate\Support\HtmlString('<img src="' . e($url) . '" style="max-height: 80px; border-radius: 6px;" />');
                })
                ->visibleOn('edit'),

            FileUpload::make('logo_url')
                ->label('Novo Logo')
                ->image()
                ->disk('public')
                ->directory('stores/logos')
                ->visibility('public')
                ->imagePreviewHeight('80'),

            Toggle::make('geocoded')
                ->label('Geocodificada'),
        ]);
    }

    /**
     * TABELA DE LISTAGEM
     * Define as colunas, filtros, busca e ações da listagem.
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('cnpj')
                    ->label('CNPJ')
                    ->searchable(),

                TextColumn::make('city')
                    ->label('Cidade')
                    ->sortable(),

                TextColumn::make('state')
                    ->label('UF')
                    ->sortable(),

                IconColumn::make('geocoded')
                    ->label('Geocodificada')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Cadastrada em')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])

            ->filters([
                SelectFilter::make('state')
                    ->label('Estado')
                    ->options(
                        Store::query()
                            ->whereNotNull('state')
                            ->distinct()
                            ->orderBy('state')
                            ->pluck('state', 'state')
                    ),

                TernaryFilter::make('geocoded')
                    ->label('Geocodificada')
                    ->trueLabel('Sim')
                    ->falseLabel('Não'),
            ])

            ->actions([
                EditAction::make(),
            ])
            ->recordUrl(null);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStores::route('/'),
            'edit'  => Pages\EditStore::route('/{record}/edit'),
        ];
    }
}
