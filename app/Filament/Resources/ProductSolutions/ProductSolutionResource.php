<?php

namespace App\Filament\Resources\ProductSolutions;

use App\Filament\Resources\ProductSolutions\Pages\CreateProductSolution;
use App\Filament\Resources\ProductSolutions\Pages\EditProductSolution;
use App\Filament\Resources\ProductSolutions\Pages\ListProductSolutions;
use App\Filament\Resources\ProductSolutions\Schemas\ProductSolutionForm;
use App\Filament\Resources\ProductSolutions\Tables\ProductSolutionsTable;
use App\Models\ProductSolution;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProductSolutionResource extends Resource
{
    protected static ?string $model = ProductSolution::class;

    protected static string | UnitEnum | null $navigationGroup = 'Products';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::PuzzlePiece;

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Solutions';

    public static function form(Schema $schema): Schema
    {
        return ProductSolutionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductSolutionsTable::configure($table);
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
            'index' => ListProductSolutions::route('/'),
            'create' => CreateProductSolution::route('/create'),
            'edit' => EditProductSolution::route('/{record}/edit'),
        ];
    }
}
