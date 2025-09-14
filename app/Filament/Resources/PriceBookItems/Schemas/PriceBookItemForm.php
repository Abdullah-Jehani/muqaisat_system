<?php

namespace App\Filament\Resources\PriceBookItems\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PriceBookItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required(),
                TextInput::make('code')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('unit')
                    ->required(),
                TextInput::make('base_price')
                    ->required()
                    ->numeric(),
                TextInput::make('labor_cost')
                    ->numeric(),
                TextInput::make('material_cost')
                    ->numeric(),
                TextInput::make('equipment_cost')
                    ->numeric(),
                Textarea::make('specifications')
                    ->columnSpanFull(),
                Textarea::make('regional_multipliers')
                    ->columnSpanFull(),
                DatePicker::make('last_updated')
                    ->required(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
