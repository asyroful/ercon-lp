<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Filament\Resources\Companies\CompanyResource;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Traits\CancelToIndex;

class EditCompany extends EditRecord
{
    use CancelToIndex;

    protected static string $resource = CompanyResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
