<?php

namespace App\Filament\Resources\HomeSettings\Pages;

use App\Filament\Resources\HomeSettings\HomeSettingResource;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Traits\CancelToIndex;
use App\Models\HomeSetting;

class EditHomeSetting extends EditRecord
{
    use CancelToIndex;

    protected static string $resource = HomeSettingResource::class;

    public function mount($record = null): void
    {
        $setting = HomeSetting::first() ?? HomeSetting::create([
            'backgrounds' => '',
            'order' => '',
        ]);

        $this->record = $setting;
        $this->authorizeAccess();

        $this->fillForm();
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl();
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
