<?php

namespace App\Filament\Traits;

use App\Models\ProductClassificationSpec;
use Illuminate\Support\Facades\DB;

trait HasProductClassificationSpecs
{
    protected function syncSpecs($classification, array $specValues): void
    {
        DB::transaction(function () use ($classification, $specValues) {
        foreach ($specValues as $specKeyId => $value) {
            if ($value) {
                ProductClassificationSpec::updateOrCreate(
                    [
                        'product_classification_id' => $classification->id,
                        'product_line_spec_key_id'   => $specKeyId,
                    ],
                    [
                        'value' => $value,
                    ]
                );
            } else {
                ProductClassificationSpec::where('product_classification_id', $classification->id)
                    ->where('product_line_spec_key_id', $specKeyId)
                    ->delete();
            }
        }
    });
    }
}
