<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static \BackedEnum|string|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?int $navigationSort = 8;
    protected static ?string $navigationLabel = 'Usuários';
    protected static ?string $modelLabel = 'Usuário';
    protected static ?string $pluralModelLabel = 'Usuários';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nome')
                ->required()
                ->maxLength(200),

            TextInput::make('email')
                ->label('E-mail')
                ->email()
                ->required()
                ->maxLength(255),

            Placeholder::make('xp_info')
                ->label('XP / Nível')
                ->content(fn ($record) => $record
                    ? "{$record->xp} XP — Nível {$record->level}"
                    : '—')
                ->visibleOn('edit'),

            Toggle::make('is_admin')
                ->label('Administrador')
                ->disabled(fn ($record) => $record?->id === auth()->id())
                ->helperText(fn ($record) => $record?->id === auth()->id()
                    ? 'Você não pode remover seu próprio acesso de administrador.'
                    : null),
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

                TextColumn::make('email')
                    ->label('E-mail')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('xp')
                    ->label('XP')
                    ->sortable(),

                TextColumn::make('level')
                    ->label('Nível')
                    ->sortable(),

                IconColumn::make('is_admin')
                    ->label('Admin')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Cadastrado em')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])

            ->filters([
                TernaryFilter::make('is_admin')
                    ->label('Administrador')
                    ->trueLabel('Apenas admins')
                    ->falseLabel('Apenas usuários'),

                TrashedFilter::make()
                    ->label('Deletados'),
            ])

            ->actions([
                EditAction::make(),
            ])

            ->recordUrl(null);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'edit'  => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
