<?php

namespace App\Observers;

use App\Models\CompanyDetail;
use Illuminate\Support\Facades\Storage;

class CompanyDetailObserver
{
    public function saved(CompanyDetail $companyDetail): void
    {
        if ($companyDetail->isDirty('hero_images')) {
            $oldFiles = $companyDetail->getOriginal('hero_images') ?? [];
            $newFiles = $companyDetail->hero_images ?? [];

            $deletedFiles = array_diff($oldFiles, $newFiles);

            foreach ($deletedFiles as $file) {
                if ($file && Storage::disk('public')->exists($file)) {
                    Storage::disk('public')->delete($file);
                }
            }
        }

        if ($companyDetail->isDirty('custom_image')) {
            $old = $companyDetail->getOriginal('custom_image');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
        }
    }

    public function deleted(CompanyDetail $companyDetail): void
    {
        $files = $companyDetail->hero_images ?? [];

        foreach ($files as $file) {
            if ($file && Storage::disk('public')->exists($file)) {
                Storage::disk('public')->delete($file);
            }
        }

        if ($companyDetail->custom_image && Storage::disk('public')->exists($companyDetail->custom_image)) {
            Storage::disk('public')->delete($companyDetail->custom_image);
        }
    }
}
