<?php

namespace App\Filament\Resources\Vehicles\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class VehicleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required(),
                TextInput::make('make')
                    ->required(),
                TextInput::make('model')
                    ->required(),
                TextInput::make('year')
                    ->required()
                    ->numeric(),
                TextInput::make('plate_number')
                    ->required(),
                TextInput::make('color'),
                TextInput::make('daily_rate')
                    ->required()
                    ->numeric(),
                TextInput::make('weekly_rate')
                    ->numeric(),
                TextInput::make('monthly_rate')
                    ->numeric(),
                TextInput::make('status')
                    ->required()
                    ->default('available'),
                Textarea::make('description')
                    ->columnSpanFull(),
            ]);
    }
}
