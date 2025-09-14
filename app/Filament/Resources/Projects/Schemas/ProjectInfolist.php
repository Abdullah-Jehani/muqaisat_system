<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProjectInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('project_code'),
                TextEntry::make('category.name')
                    ->label('Category'),
                TextEntry::make('status'),
                TextEntry::make('location'),
                TextEntry::make('region')
                    ->placeholder('-'),
                TextEntry::make('latitude')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('longitude')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('budget')
                    ->numeric(),
                TextEntry::make('actual_cost')
                    ->numeric(),
                TextEntry::make('progress_percentage')
                    ->numeric(),
                TextEntry::make('start_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('planned_end_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('actual_end_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('contractor')
                    ->placeholder('-'),
                TextEntry::make('consultant')
                    ->placeholder('-'),
                TextEntry::make('ministry')
                    ->placeholder('-'),
                TextEntry::make('notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('attachments')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
