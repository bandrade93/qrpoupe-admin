<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BrandResource\Pages;
use App\Models\Brand;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\DeleteAction as TableDeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BrandResource extends Resource
{
    protected static ?string $model = Brand::class;

    protected static \BackedEnum|string|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?int $navigationSort = 5;
    protected static ?string $navigationLabel = 'Marcas';
    protected static ?string $modelLabel = 'Marca';
    protected static ?string $pluralModelLabel = 'Marcas';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nome')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(200),

            TextInput::make('country')
                ->label('País')
                ->maxLength(100)
                ->placeholder('Ex: Brasil'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('country')
                    ->label('País')
                    ->placeholder('—')
                    ->sortable(),

                TextColumn::make('products_count')
                    ->label('Produtos')
                    ->counts('products')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])

            ->actions([
                ViewAction::make(),
                EditAction::make(),
                TableDeleteAction::make()
                    ->before(function (Brand $record, TableDeleteAction $action) {
                        if ($record->products()->exists()) {
                            Notification::make()
                                ->danger()
                                ->title('Não é possível excluir')
                                ->body("Esta marca possui {$record->products()->count()} produto(s) vinculado(s).")
                                ->send();
                            $action->cancel();
                        }
                    }),
            ])

            ->recordUrl(null);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListBrands::route('/'),
            'create' => Pages\CreateBrand::route('/create'),
            'view'   => Pages\ViewBrand::route('/{record}'),
            'edit'   => Pages\EditBrand::route('/{record}/edit'),
        ];
    }
}
