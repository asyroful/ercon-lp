<?php

namespace App\Filament\Resources\Documentaries\Pages;

use App\Filament\Resources\Documentaries\DocumentaryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDocumentaries extends ListRecords
{
    protected static string $resource = DocumentaryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
