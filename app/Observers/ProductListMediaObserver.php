<?php

namespace App\Observers;

use App\Models\ProductListMedia;
use Illuminate\Support\Facades\Storage;

class ProductListMediaObserver
{
    public function saved(ProductListMedia $productListMedia): void
    {
        if ($productListMedia->type === 'link' && $productListMedia->getOriginal('image_path')) {
            $old = $productListMedia->getOriginal('image_path');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
            $productListMedia->image_path = null;
            $productListMedia->saveQuietly();
        }

        if ($productListMedia->type === 'image' && $productListMedia->getOriginal('url')) {
            $productListMedia->url = null;
            $productListMedia->saveQuietly();
        }

        if ($productListMedia->isDirty('image_path')) {
            $old = $productListMedia->getOriginal('image_path');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
        }
    }

    public function deleted(ProductListMedia $productListMedia): void
    {
        $file = $productListMedia->image_path;
        if ($file && Storage::disk('public')->exists($file)) {
            Storage::disk('public')->delete($file);
        }
    }
}
