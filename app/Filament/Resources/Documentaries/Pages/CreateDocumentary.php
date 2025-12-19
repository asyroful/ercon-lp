<?php

namespace App\Filament\Resources\Documentaries\Pages;

use App\Filament\Resources\Documentaries\DocumentaryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDocumentary extends CreateRecord
{
    protected static string $resource = DocumentaryResource::class;

    protected static bool $canCreateAnother = false;
}
