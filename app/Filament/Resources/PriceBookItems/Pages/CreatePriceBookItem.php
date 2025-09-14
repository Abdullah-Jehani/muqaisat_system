<?php

namespace App\Filament\Resources\PriceBookItems\Pages;

use App\Filament\Resources\PriceBookItems\PriceBookItemResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePriceBookItem extends CreateRecord
{
    protected static string $resource = PriceBookItemResource::class;
}
