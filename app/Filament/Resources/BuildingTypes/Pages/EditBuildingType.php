<?php

namespace App\Filament\Resources\BuildingTypes\Pages;

use App\Filament\Resources\BuildingTypes\BuildingTypeResource;
use App\Filament\Actions\SafeDeleteAction;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Traits\CancelToIndex;

class EditBuildingType extends EditRecord
{
    use CancelToIndex;

    protected static string $resource = BuildingTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            SafeDeleteAction::make(),
        ];
    }
}
