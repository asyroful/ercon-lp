<?php

namespace App\Filament\Resources\ProductClassifications;

use App\Filament\Resources\ProductClassifications\Pages\CreateProductClassification;
use App\Filament\Resources\ProductClassifications\Pages\EditProductClassification;
use App\Filament\Resources\ProductClassifications\Pages\ListProductClassifications;
use App\Filament\Resources\ProductClassifications\Schemas\ProductClassificationForm;
use App\Filament\Resources\ProductClassifications\Tables\ProductClassificationsTable;
use App\Models\ProductClassification;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProductClassificationResource extends Resource
{
    protected static ?string $model = ProductClassification::class;
    
    protected static string | UnitEnum | null $navigationGroup = 'Products';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Squares2x2;

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Classifications';

    public static function form(Schema $schema): Schema
    {
        return ProductClassificationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductClassificationsTable::configure($table);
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
            'index' => ListProductClassifications::route('/'),
            'create' => CreateProductClassification::route('/create'),
            'edit' => EditProductClassification::route('/{record}/edit'),
        ];
    }
}
