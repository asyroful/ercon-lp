<?php

namespace App\Observers;

use App\Models\Journey;
use Illuminate\Support\Facades\Storage;

class JourneyObserver
{
    public function saved(Journey $journey): void
    {
        if ($journey->isDirty('image_path')) {
            $old = $journey->getOriginal('image_path');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
        }
    }

    public function deleted(Journey $journey): void
    {
        Storage::disk('public')->delete($journey->image_path);
    }
}
