<?php

namespace App\Observers;

use App\Models\ProductSolution;
use Illuminate\Support\Facades\Storage;

class ProductSolutionObserver
{
    public function saved(ProductSolution $productSolution): void
    {
        if ($productSolution->isDirty('image_path')) {
            $old = $productSolution->getOriginal('image_path');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
        }
    }

    public function deleted(ProductSolution $productSolution): void
    {
        $file = $productSolution->image_path;
        if ($file && Storage::disk('public')->exists($file)) {
            Storage::disk('public')->delete($file);
        }
    }
}
