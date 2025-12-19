<?php

namespace App\Observers;

use App\Models\Achievement;
use Illuminate\Support\Facades\Storage;

class AchievementObserver
{
    public function saved(Achievement $achievement): void
    {
        if ($achievement->isDirty('image_path')) {
            $old = $achievement->getOriginal('image_path');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
        }
    }

    public function deleted(Achievement $achievement): void
    {
        Storage::disk('public')->delete($achievement->image_path);
    }
}
