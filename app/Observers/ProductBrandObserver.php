<?php

namespace App\Observers;

use App\Models\ProductBrand;
use Illuminate\Support\Facades\Storage;

class ProductBrandObserver
{
    public function saved(ProductBrand $productBrand): void
    {
        if ($productBrand->isDirty('logo_path')) {
            $oldLogo = $productBrand->getOriginal('logo_path');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
        }

        if ($productBrand->isDirty('image_path')) {
            $old = $productBrand->getOriginal('image_path');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
        }
    }

    public function deleted(ProductBrand $productBrand): void
    {
        if ($productBrand->logo && Storage::disk('public')->exists($productBrand->logo)) {
            Storage::disk('public')->delete($productBrand->logo);
        }

        if ($productBrand->image_path && Storage::disk('public')->exists($productBrand->image_path)) {
            Storage::disk('public')->delete($productBrand->image_path);
        }
    }
}
