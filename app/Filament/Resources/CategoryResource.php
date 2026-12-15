<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\DeleteAction as TableDeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static \BackedEnum|string|null $navigationIcon = Heroicon::OutlinedFolder;

    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Categorias';
    protected static ?string $modelLabel = 'Categoria';
    protected static ?string $pluralModelLabel = 'Categorias';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nome')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(100),

            Textarea::make('ncm_prefixes')
                ->label('Prefixos NCM')
                ->helperText('Prefixos NCM separados por vírgula. Ex: 0101,0102,2106')
                ->rows(3),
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

                TextColumn::make('ncm_prefixes')
                    ->label('Prefixos NCM')
                    ->limit(50)
                    ->placeholder('—'),

                TextColumn::make('products_count')
                    ->label('Produtos')
                    ->counts('products')
                    ->sortable(),
            ])

            ->actions([
                ViewAction::make(),
                EditAction::make(),
                TableDeleteAction::make()
                    ->before(function (Category $record, TableDeleteAction $action) {
                        if ($record->products()->exists()) {
                            Notification::make()
                                ->danger()
                                ->title('Não é possível excluir')
                                ->body("Esta categoria possui {$record->products()->count()} produto(s) vinculado(s).")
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
            'index'  => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'view'   => Pages\ViewCategory::route('/{record}'),
            'edit'   => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
