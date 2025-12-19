<?php

namespace App\Filament\Resources\Projects\Pages;

use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Actions\SafeDeleteAction;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Traits\CancelToIndex;

class EditProject extends EditRecord
{
    use CancelToIndex;

    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            SafeDeleteAction::make(),
        ];
    }
}
