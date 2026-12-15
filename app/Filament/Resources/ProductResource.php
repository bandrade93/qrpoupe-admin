<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Filament\Actions\EditAction; // usado nas pages, não na table
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static \BackedEnum|string|null $navigationIcon = Heroicon::OutlinedCube;

    protected static ?int $navigationSort = 7;
    protected static ?string $navigationLabel = 'Produtos';
    protected static ?string $modelLabel = 'Produto';
    protected static ?string $pluralModelLabel = 'Produtos';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nome')
                ->maxLength(300),

            TextInput::make('name_fallback')
                ->label('Nome da NF-e')
                ->maxLength(300)
                ->disabled()
                ->helperText('Preenchido automaticamente pela NF-e. Não editável.'),

            TextInput::make('ean')
                ->label('EAN')
                ->maxLength(14)
                ->disabled(),

            TextInput::make('unit')
                ->label('Unidade')
                ->maxLength(20),

            Select::make('brand_id')
                ->label('Marca')
                ->relationship('brand', 'name')
                ->searchable()
                ->preload()
                ->nullable(),

            Select::make('category_id')
                ->label('Categoria')
                ->relationship('category', 'name')
                ->searchable()
                ->preload()
                ->nullable(),

            Placeholder::make('image_preview')
                ->label('Imagem Atual')
                ->content(function ($record) {
                    $url = $record?->image_url;
                    if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
                        return 'Nenhuma imagem cadastrada';
                    }
                    return new \Illuminate\Support\HtmlString('<img src="' . e($url) . '" style="max-height: 100px; border-radius: 6px;" />');
                })
                ->visibleOn('edit'),

            FileUpload::make('image_url')
                ->label('Nova Imagem')
                ->image()
                ->disk('public')
                ->directory('products/images')
                ->visibility('public')
                ->imagePreviewHeight('80'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ean')
                    ->label('EAN')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->placeholder('— sem nome —')
                    ->color(fn ($record) => !$record->name ? 'warning' : null),

                TextColumn::make('name_fallback')
                    ->label('Nome NF-e')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('brand.name')
                    ->label('Marca')
                    ->sortable()
                    ->placeholder('—'),

                TextColumn::make('category.name')
                    ->label('Categoria')
                    ->sortable()
                    ->placeholder('—'),

                TextColumn::make('unit')
                    ->label('Unidade'),

                IconColumn::make('image_url')
                    ->label('Imagem')
                    ->boolean()
                    ->getStateUsing(fn ($record) => filled($record->image_url)),
            ])

            ->filters([
                SelectFilter::make('category_id')
                    ->label('Categoria')
                    ->relationship('category', 'name'),

                SelectFilter::make('brand_id')
                    ->label('Marca')
                    ->relationship('brand', 'name'),

                TernaryFilter::make('image_url')
                    ->label('Com imagem')
                    ->nullable()
                    ->trueLabel('Com imagem')
                    ->falseLabel('Sem imagem'),

                TernaryFilter::make('name')
                    ->label('Com nome')
                    ->nullable()
                    ->trueLabel('Com nome')
                    ->falseLabel('Sem nome (pendente enriquecimento)'),
            ])

            ->actions([
                \Filament\Actions\EditAction::make(),
            ])

            ->recordUrl(null);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'edit'  => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
