<?php

namespace App\Observers;

use App\Models\ProductList;
use Illuminate\Support\Facades\Storage;

class ProductListObserver
{
    public function saved(ProductList $productList): void
    {
        if ($productList->isDirty('images')) {
            $oldFiles = $productList->getOriginal('images') ?? [];
            $newFiles = $productList->images ?? [];

            $deletedFiles = array_diff($oldFiles, $newFiles);

            foreach ($deletedFiles as $file) {
                if ($file && Storage::disk('public')->exists($file)) {
                    Storage::disk('public')->delete($file);
                }
            }
        }
    }

    public function deleted(ProductList $productList): void
    {
        $files = $productList->images ?? [];

        foreach ($files as $file) {
            if ($file && Storage::disk('public')->exists($file)) {
                Storage::disk('public')->delete($file);
            }
        }
    }
}
