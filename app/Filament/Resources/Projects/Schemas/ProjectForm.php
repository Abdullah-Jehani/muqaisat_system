<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('project_code')
                    ->required(),
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required(),
                TextInput::make('status')
                    ->required()
                    ->default('planning'),
                TextInput::make('location')
                    ->required(),
                TextInput::make('region'),
                TextInput::make('latitude')
                    ->numeric(),
                TextInput::make('longitude')
                    ->numeric(),
                TextInput::make('budget')
                    ->required()
                    ->numeric(),
                TextInput::make('actual_cost')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('progress_percentage')
                    ->required()
                    ->numeric()
                    ->default(0),
                DatePicker::make('start_date'),
                DatePicker::make('planned_end_date'),
                DatePicker::make('actual_end_date'),
                TextInput::make('contractor'),
                TextInput::make('consultant'),
                TextInput::make('ministry'),
                Textarea::make('notes')
                    ->columnSpanFull(),
                Textarea::make('attachments')
                    ->columnSpanFull(),
            ]);
    }
}
