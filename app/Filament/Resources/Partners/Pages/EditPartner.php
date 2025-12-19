<?php

namespace App\Filament\Resources\Partners\Pages;

use App\Filament\Resources\Partners\PartnerResource;
use App\Filament\Actions\SafeDeleteAction;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Traits\CancelToIndex;

class EditPartner extends EditRecord
{
    use CancelToIndex;

    protected static string $resource = PartnerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            SafeDeleteAction::make(),
        ];
    }
}
