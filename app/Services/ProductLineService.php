<?php

namespace App\Services;

use App\Models\ProductLine;

class ProductLineService
{
    public function getClassifications($id)
    {
        return ProductLine::with([
            'classifications.productList:id,slug',
            'classifications.specs.specKey:id,name',
        ])->findOrFail($id);
    }
}
