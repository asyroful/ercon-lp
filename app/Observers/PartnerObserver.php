<?php

namespace App\Observers;

use App\Models\Partner;
use Illuminate\Support\Facades\Storage;

class PartnerObserver
{
    public function saved(Partner $partner): void
    {
        if ($partner->isDirty('logo_path')) {
            $old = $partner->getOriginal('logo_path');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
        }
    }

    public function deleted(Partner $partner): void
    {
        Storage::disk('public')->delete($partner->logo_path);
    }
}
