<?php

namespace App\Filament\Resources\CompanyDetails\Pages;

use App\Filament\Resources\CompanyDetails\CompanyDetailResource;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Traits\CancelToIndex;

class EditCompanyDetail extends EditRecord
{
    use CancelToIndex;

    protected static string $resource = CompanyDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
