<?php

namespace App\Filament\Resources\ProductClassifications\Pages;

use App\Models\ProductClassification;
use App\Filament\Resources\ProductClassifications\ProductClassificationResource;
use App\Filament\Traits\HasProductClassificationSpecs;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;

class CreateProductClassification extends CreateRecord
{
    use HasProductClassificationSpecs;

    protected static string $resource = ProductClassificationResource::class;

    protected static bool $canCreateAnother = false;

    protected function handleRecordCreation(array $data): ProductClassification
    {
        $specValues = $data['spec_values'] ?? [];

        unset($data['spec_values']);

        return DB::transaction(function () use ($data, $specValues) {
            $classification = ProductClassification::create($data);

            $this->syncSpecs($classification, $specValues);

            return $classification->fresh();
        });
    }
}
