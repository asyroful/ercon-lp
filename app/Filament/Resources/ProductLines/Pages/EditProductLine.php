<?php

namespace App\Filament\Resources\ProductLines\Pages;

use App\Filament\Actions\SafeDeleteAction;
use App\Filament\Resources\ProductLines\ProductLineResource;
use App\Filament\Traits\CancelToIndex;
use Filament\Resources\Pages\EditRecord;

class EditProductLine extends EditRecord
{
    use CancelToIndex;

    protected static string $resource = ProductLineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            SafeDeleteAction::make(),
        ];
    }
}
