<?php

namespace App\Filament\Resources\Contacts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;

class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(2)
                    ->schema([
                        Select::make('company_id')
                            ->label('Company')
                            ->relationship('company', 'name')
                            ->prefixIcon(Heroicon::BuildingOffice)
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('category_contact_id')
                            ->label('Category')
                            ->relationship('categoryContact', 'name')
                            ->prefixIcon(Heroicon::Tag)
                            ->required(),
                        TextInput::make('email')
                            ->email()
                            ->prefixIcon(Heroicon::Envelope)
                            ->required(),
                        TextInput::make('phone')
                            ->tel()
                            ->prefixIcon(Heroicon::Phone),
                        TextInput::make('address')
                            ->prefixIcon(Heroicon::MapPin),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
