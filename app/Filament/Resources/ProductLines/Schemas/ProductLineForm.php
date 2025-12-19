<?php

namespace App\Filament\Resources\ProductLines\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;

class ProductLineForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('')
                    ->schema([
                        Select::make('product_brand_id')
                            ->relationship('brand', 'name')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->label('Product brand')
                            ->prefixIcon(Heroicon::Tag)
                            ->required(),
                        TextInput::make('name')
                            ->prefixIcon(Heroicon::Pencil)
                            ->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Specifications')
                    ->schema([
                        Repeater::make('specKeys')
                            ->relationship('specKeys')
                            ->label('Specification key')
                            ->simple(
                                TextInput::make('name')
                                    ->prefixIcon(Heroicon::Key)
                                    ->required(),
                            )
                            ->addActionLabel('Add specification key')
                            ->required()
                            ->defaultItems(3)
                            ->minItems(1),
                    ]),
            ]);
    }
}
