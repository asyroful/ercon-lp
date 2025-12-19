<?php

namespace App\Filament\Resources\BuildingTypes\Pages;

use App\Filament\Resources\BuildingTypes\BuildingTypeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBuildingType extends CreateRecord
{
    protected static string $resource = BuildingTypeResource::class;

    protected static bool $canCreateAnother = false;
}
