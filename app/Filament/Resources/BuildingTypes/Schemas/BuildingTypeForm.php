<?php

namespace App\Filament\Resources\BuildingTypes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;

class BuildingTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextInput::make('name')
                            ->prefixIcon(Heroicon::Pencil)
                            ->required()
                            ->unique(ignoreRecord: true),
                    ]),
            ]);
    }
}
