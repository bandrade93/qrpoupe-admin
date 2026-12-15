<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AchievementResource\Pages;
use App\Models\Achievement;
use Filament\Actions\DeleteAction;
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

class AchievementResource extends Resource
{
    protected static ?string $model = Achievement::class;

    protected static \BackedEnum|string|null $navigationIcon = Heroicon::OutlinedTrophy;

    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = 'Conquistas';
    protected static ?string $modelLabel = 'Conquista';
    protected static ?string $pluralModelLabel = 'Conquistas';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('key')
                ->label('Chave')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(50)
                ->helperText('Identificador único. Ex: first_scan, ten_scans'),

            TextInput::make('name')
                ->label('Nome')
                ->required()
                ->maxLength(100),

            TextInput::make('description')
                ->label('Descrição')
                ->required()
                ->maxLength(300),

            TextInput::make('xp_reward')
                ->label('Recompensa XP')
                ->numeric()
                ->default(0)
                ->minValue(0),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')
                    ->label('Chave')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable(),

                TextColumn::make('description')
                    ->label('Descrição')
                    ->limit(60),

                TextColumn::make('xp_reward')
                    ->label('XP')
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
                    ->before(function (Achievement $record, TableDeleteAction $action) {
                        if ($record->userAchievements()->exists()) {
                            Notification::make()
                                ->danger()
                                ->title('Não é possível excluir')
                                ->body("Esta conquista está vinculada a {$record->userAchievements()->count()} usuário(s).")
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
            'index'  => Pages\ListAchievements::route('/'),
            'create' => Pages\CreateAchievement::route('/create'),
            'view'   => Pages\ViewAchievement::route('/{record}'),
            'edit'   => Pages\EditAchievement::route('/{record}/edit'),
        ];
    }
}
