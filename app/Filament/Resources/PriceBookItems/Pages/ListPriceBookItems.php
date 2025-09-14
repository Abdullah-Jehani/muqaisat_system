<?php

namespace App\Filament\Resources\PriceBookItems\Pages;

use App\Filament\Resources\PriceBookItems\PriceBookItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPriceBookItems extends ListRecords
{
    protected static string $resource = PriceBookItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
