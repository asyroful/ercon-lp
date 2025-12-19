<?php

namespace App\Observers;

use App\Models\ProductClassification;
use Illuminate\Support\Facades\Storage;

class ProductClassificationObserver
{
    public function saved(ProductClassification $productClassification): void
    {
        if ($productClassification->isDirty('image_path')) {
            $old = $productClassification->getOriginal('image_path');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
        }
    }

    public function deleted(ProductClassification $productClassification): void
    {
        $file = $productClassification->image_path;
        if ($file && Storage::disk('public')->exists($file)) {
            Storage::disk('public')->delete($file);
        }
    }
}
