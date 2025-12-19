<?php

namespace App\Filament\Resources\ProductBrands\Pages;

use App\Filament\Resources\ProductBrands\ProductBrandResource;
use App\Filament\Actions\SafeDeleteAction;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Traits\CancelToIndex;

class EditProductBrand extends EditRecord
{
    use CancelToIndex;

    protected static string $resource = ProductBrandResource::class;

    protected function getHeaderActions(): array
    {
        return [
            SafeDeleteAction::make(),
        ];
    }
}
