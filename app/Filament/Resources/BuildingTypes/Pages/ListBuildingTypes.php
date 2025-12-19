<?php

namespace App\Filament\Resources\BuildingTypes\Pages;

use App\Filament\Resources\BuildingTypes\BuildingTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBuildingTypes extends ListRecords
{
    protected static string $resource = BuildingTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
