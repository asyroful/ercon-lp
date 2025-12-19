<?php

namespace App\Filament\Resources\Documentaries\Pages;

use App\Filament\Resources\Documentaries\DocumentaryResource;
use App\Filament\Actions\SafeDeleteAction;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Traits\CancelToIndex;

class EditDocumentary extends EditRecord
{
    use CancelToIndex;

    protected static string $resource = DocumentaryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            SafeDeleteAction::make(),
        ];
    }
}
