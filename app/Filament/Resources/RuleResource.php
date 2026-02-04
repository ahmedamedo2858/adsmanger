<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RuleResource\Pages;
use App\Models\Rule;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;

class RuleResource extends Resource
{
    protected static ?string $model = Rule::class;

    protected static ?string $navigationIcon = 'heroicon-o-adjustments-horizontal';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('campaign_id')
                    ->relationship('campaign', 'name')
                    ->searchable()
                    ->required(),
                Forms\Components\Select::make('type')
                    ->options([
                        'time' => 'Time',
                        'day' => 'Day',
                        'category' => 'Category',
                    ])
                    ->required(),
                Forms\Components\Textarea::make('payload')
                    ->helperText('JSON payload, e.g. {"start":"09:00","end":"17:00"}')
                    ->required()
                    ->json(),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('campaign.name')->label('Campaign'),
                Tables\Columns\TextColumn::make('type'),
                Tables\Columns\TextColumn::make('payload')->limit(50),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRules::route('/'),
            'create' => Pages\CreateRule::route('/create'),
            'edit' => Pages\EditRule::route('/{record}/edit'),
        ];
    }
}
