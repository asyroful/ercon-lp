<?php

namespace App\Filament\Resources\ProductClassifications\Pages;

use App\Filament\Resources\ProductClassifications\ProductClassificationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProductClassifications extends ListRecords
{
    protected static string $resource = ProductClassificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
