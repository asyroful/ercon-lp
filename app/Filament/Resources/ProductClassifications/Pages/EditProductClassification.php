<?php

namespace App\Filament\Resources\ProductClassifications\Pages;

use App\Filament\Resources\ProductClassifications\ProductClassificationResource;
use App\Filament\Traits\CancelToIndex;
use App\Filament\Traits\HasProductClassificationSpecs;
use App\Filament\Actions\SafeDeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EditProductClassification extends EditRecord
{
    use CancelToIndex, HasProductClassificationSpecs;

    protected static string $resource = ProductClassificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            SafeDeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if ($this->record) {
            $data['spec_values'] = $this->record->specs
                ->pluck('value', 'product_line_spec_key_id')
                ->toArray();
        }

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $specValues = $data['spec_values'] ?? [];

        unset($data['spec_values']);

        DB::transaction(function () use ($record, $data, $specValues) {
            $record->update($data);

            $this->syncSpecs($record, $specValues);
        });

        return $record->fresh();
    }
}
