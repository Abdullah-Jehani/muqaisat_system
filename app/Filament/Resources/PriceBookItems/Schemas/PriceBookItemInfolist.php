<?php

namespace App\Filament\Resources\PriceBookItems\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PriceBookItemInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('category.name')
                    ->label('Category'),
                TextEntry::make('code'),
                TextEntry::make('name'),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('unit'),
                TextEntry::make('base_price')
                    ->numeric(),
                TextEntry::make('labor_cost')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('material_cost')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('equipment_cost')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('specifications')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('regional_multipliers')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('last_updated')
                    ->date(),
                IconEntry::make('is_active')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
