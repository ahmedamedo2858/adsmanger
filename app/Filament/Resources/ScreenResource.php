<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ScreenResource\Pages;
use App\Models\Screen;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;

class ScreenResource extends Resource
{
    protected static ?string $model = Screen::class;

    protected static ?string $navigationIcon = 'heroicon-o-tv';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('store_id')
                    ->relationship('store', 'name')
                    ->searchable()
                    ->required(),
                Forms\Components\TextInput::make('name')->required(),
                Forms\Components\TextInput::make('location_tag'),
                Forms\Components\TextInput::make('player_token')->disabled(),
                Forms\Components\DateTimePicker::make('last_seen_at')->disabled(),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('store.name')->label('Store')->searchable(),
                Tables\Columns\TextColumn::make('location_tag'),
                Tables\Columns\TextColumn::make('player_token')->copyable(),
                Tables\Columns\TextColumn::make('player_url')
                    ->label('Player URL')
                    ->getStateUsing(fn (Screen $record) => url("/player/{$record->id}?token={$record->player_token}"))
                    ->copyable(),
                Tables\Columns\TextColumn::make('last_seen_at')->dateTime(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListScreens::route('/'),
            'create' => Pages\CreateScreen::route('/create'),
            'edit' => Pages\EditScreen::route('/{record}/edit'),
        ];
    }
}
