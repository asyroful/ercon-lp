<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        Select::make('company_id')
                            ->label('Company')
                            ->relationship('company', 'name')
                            ->prefixIcon(Heroicon::BuildingOffice)
                            ->searchable()
                            ->preload()
                            ->required(),
                        Section::make('Main Service')
                            ->columns(2)
                            ->schema([
                                TextInput::make('title')
                                    ->prefixIcon(Heroicon::WrenchScrewdriver)
                                    ->required(),
                                Textarea::make('description')
                                    ->maxLength(500)
                                    ->reactive()
                                    ->hint(fn ($state) => strlen($state ?? '') . '/500')
                                    ->autosize(),
                            ])
                            ->columnSpanFull(),
                        Section::make('Sub Services')
                            ->schema([
                                Repeater::make('subServices')
                                    ->relationship('subServices')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('title')
                                            ->label('Title')
                                            ->required(),
                                        Textarea::make('description')
                                            ->maxLength(200)
                                            ->reactive()
                                            ->hint(fn ($state) => strlen($state ?? '') . '/200')
                                            ->autosize(),
                                    ])
                                    ->addActionLabel('Add sub service')
                                    ->mutateRelationshipDataBeforeCreateUsing(function (array $data, $get, $record) {
                                        $data['company_id'] = $record->company_id ?? $get('company_id');
                                        $data['type'] = 'sub';
                                        return $data;
                                    }),
                            ])
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
