<?php

namespace App\Observers;

use App\Models\Company;
use Illuminate\Support\Facades\Storage;

class CompanyObserver
{
    public function saved(Company $company): void
    {
        if ($company->isDirty('image_path')) {
            $old = $company->getOriginal('image_path');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
        }
    }

    public function deleted(Company $company): void
    {
        Storage::disk('public')->delete($company->image_path);
    }
}
