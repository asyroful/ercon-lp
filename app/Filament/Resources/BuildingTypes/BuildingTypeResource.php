<?php

namespace App\Filament\Resources\BuildingTypes;

use App\Filament\Resources\BuildingTypes\Pages\CreateBuildingType;
use App\Filament\Resources\BuildingTypes\Pages\EditBuildingType;
use App\Filament\Resources\BuildingTypes\Pages\ListBuildingTypes;
use App\Filament\Resources\BuildingTypes\Schemas\BuildingTypeForm;
use App\Filament\Resources\BuildingTypes\Tables\BuildingTypesTable;
use App\Models\BuildingType;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BuildingTypeResource extends Resource
{
    protected static ?string $model = BuildingType::class;

    protected static string | UnitEnum | null $navigationGroup = 'Projects';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::BuildingOffice2;

    public static function form(Schema $schema): Schema
    {
        return BuildingTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BuildingTypesTable::configure($table);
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
            'index' => ListBuildingTypes::route('/'),
            'create' => CreateBuildingType::route('/create'),
            'edit' => EditBuildingType::route('/{record}/edit'),
        ];
    }
}
