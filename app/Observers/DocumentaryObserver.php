<?php

namespace App\Observers;

use App\Models\Documentary;
use Illuminate\Support\Facades\Storage;

class DocumentaryObserver
{
    public function saved(Documentary $documentary): void
    {
        if ($documentary->isDirty('images')) {
            $oldFiles = $documentary->getOriginal('images') ?? [];
            $newFiles = $documentary->images ?? [];
            $deletedFiles = array_diff($oldFiles, $newFiles);

            Storage::disk('public')->delete($deletedFiles);
        }
    }

    public function deleted(Documentary $documentary): void
    {
        Storage::disk('public')->delete($documentary->images ?? []);
    }
}
