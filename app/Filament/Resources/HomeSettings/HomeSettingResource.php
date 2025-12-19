<?php

namespace App\Filament\Resources\HomeSettings;

use App\Filament\Resources\HomeSettings\Pages\EditHomeSetting;
use App\Filament\Resources\HomeSettings\Schemas\HomeSettingForm;
use App\Models\HomeSetting;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HomeSettingResource extends Resource
{
    protected static ?string $model = HomeSetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Cog8Tooth;

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return HomeSettingForm::configure($schema);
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
            'index' => EditHomeSetting::route('/'),
        ];
    }
}
