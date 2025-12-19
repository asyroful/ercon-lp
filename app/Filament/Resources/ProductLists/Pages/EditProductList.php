<?php

namespace App\Filament\Resources\ProductLists\Pages;

use App\Filament\Resources\ProductLists\ProductListResource;
use App\Filament\Traits\CancelToIndex;
use App\Filament\Actions\SafeDeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProductList extends EditRecord
{
    use CancelToIndex;

    protected static string $resource = ProductListResource::class;

    protected function getHeaderActions(): array
    {
        return [
            SafeDeleteAction::make(),
        ];
    }
}
