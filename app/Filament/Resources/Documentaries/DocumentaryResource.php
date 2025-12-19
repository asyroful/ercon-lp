<?php

namespace App\Filament\Resources\Documentaries;

use App\Filament\Resources\Documentaries\Pages\CreateDocumentary;
use App\Filament\Resources\Documentaries\Pages\EditDocumentary;
use App\Filament\Resources\Documentaries\Pages\ListDocumentaries;
use App\Filament\Resources\Documentaries\Schemas\DocumentaryForm;
use App\Filament\Resources\Documentaries\Tables\DocumentariesTable;
use App\Models\Documentary;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DocumentaryResource extends Resource
{
    protected static ?string $model = Documentary::class;

    protected static string | UnitEnum | null $navigationGroup = 'About Us';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Photo;

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'Documentaries';

    public static function form(Schema $schema): Schema
    {
        return DocumentaryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DocumentariesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDocumentaries::route('/'),
            'create' => CreateDocumentary::route('/create'),
            'edit' => EditDocumentary::route('/{record}/edit'),
        ];
    }
}
