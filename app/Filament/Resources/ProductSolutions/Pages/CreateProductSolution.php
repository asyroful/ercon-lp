<?php

namespace App\Filament\Resources\ProductSolutions\Pages;

use App\Filament\Resources\ProductSolutions\ProductSolutionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProductSolution extends CreateRecord
{
    protected static string $resource = ProductSolutionResource::class;

    protected static bool $canCreateAnother = false;
}
