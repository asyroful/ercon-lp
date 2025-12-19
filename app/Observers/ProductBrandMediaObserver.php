<?php

namespace App\Observers;

use App\Models\ProductBrandMedia;
use Illuminate\Support\Facades\Storage;

class ProductBrandMediaObserver
{
    public function saved(ProductBrandMedia $productBrandMedia): void
    {
        if ($productBrandMedia->type === 'link' && $productBrandMedia->getOriginal('path')) {
            $old = $productBrandMedia->getOriginal('path');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
            $productBrandMedia->path = null;
            $productBrandMedia->saveQuietly();
        }

        if ($productBrandMedia->type === 'image' && $productBrandMedia->getOriginal('url')) {
            $productBrandMedia->url = null;
            $productBrandMedia->saveQuietly();
        }

        if ($productBrandMedia->isDirty('path')) {
            $old = $productBrandMedia->getOriginal('path');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
        }
    }

    public function deleted(ProductBrandMedia $productBrandMedia): void
    {
        $file = $productBrandMedia->path;
        if ($file && Storage::disk('public')->exists($file)) {
            Storage::disk('public')->delete($file);
        }
    }
}
