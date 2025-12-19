<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Filament\Actions\SafeDeleteAction;
use App\Filament\Traits\CancelToIndex;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    use CancelToIndex;

    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            SafeDeleteAction::make(),
        ];
    }
}
