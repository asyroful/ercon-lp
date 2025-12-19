<?php

namespace App\Filament\Resources\ProductSolutions\Pages;

use App\Filament\Resources\ProductSolutions\ProductSolutionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProductSolutions extends ListRecords
{
    protected static string $resource = ProductSolutionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
