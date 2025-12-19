<?php

namespace App\Filament\Resources\AboutUs\Pages;

use App\Filament\Resources\AboutUs\AboutUsResource;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Traits\CancelToIndex;
use App\Models\AboutUs;

class EditAboutUs extends EditRecord
{
    use CancelToIndex;

    protected static string $resource = AboutUsResource::class;

    protected static ?string $title = 'Edit Vision & Mission';

    public function mount($record = null): void
    {
        $about = AboutUs::first() ?? AboutUs::create([
            'vision' => '',
            'mission' => '',
        ]);

        $this->record = $about;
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
