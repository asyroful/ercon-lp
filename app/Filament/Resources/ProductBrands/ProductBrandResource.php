<?php

namespace App\Filament\Resources\ProductBrands;

use App\Filament\Resources\ProductBrands\Pages\CreateProductBrand;
use App\Filament\Resources\ProductBrands\Pages\EditProductBrand;
use App\Filament\Resources\ProductBrands\Pages\ListProductBrands;
use App\Filament\Resources\ProductBrands\Schemas\ProductBrandForm;
use App\Filament\Resources\ProductBrands\Tables\ProductBrandsTable;
use App\Models\ProductBrand;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProductBrandResource extends Resource
{
    protected static ?string $model = ProductBrand::class;
    
    protected static string | UnitEnum | null $navigationGroup = 'Products';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Tag;

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Brands';

    public static function form(Schema $schema): Schema
    {
        return ProductBrandForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductBrandsTable::configure($table);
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
            'index' => ListProductBrands::route('/'),
            'create' => CreateProductBrand::route('/create'),
            'edit' => EditProductBrand::route('/{record}/edit'),
        ];
    }
}
