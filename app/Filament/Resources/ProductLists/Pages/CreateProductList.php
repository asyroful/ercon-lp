<?php

namespace App\Filament\Resources\ProductLists\Pages;

use App\Filament\Resources\ProductLists\ProductListResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProductList extends CreateRecord
{
    protected static string $resource = ProductListResource::class;

    protected static bool $canCreateAnother = false;
}
