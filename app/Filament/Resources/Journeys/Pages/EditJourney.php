<?php

namespace App\Filament\Resources\Journeys\Pages;

use App\Filament\Resources\Journeys\JourneyResource;
use App\Filament\Actions\SafeDeleteAction;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Traits\CancelToIndex;

class EditJourney extends EditRecord
{
    use CancelToIndex;

    protected static string $resource = JourneyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            SafeDeleteAction::make(),
        ];
    }
}
