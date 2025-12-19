<?php

namespace App\Filament\Resources\ProductSolutions\Pages;

use App\Filament\Resources\ProductSolutions\ProductSolutionResource;
use App\Filament\Actions\SafeDeleteAction;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Traits\CancelToIndex;

class EditProductSolution extends EditRecord
{
    use CancelToIndex;

    protected static string $resource = ProductSolutionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            SafeDeleteAction::make(),
        ];
    }
}
