<?php

namespace App\Filament\Resources\Partners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        FileUpload::make('logo_path')
                            ->label('Logo')
                            ->helperText('Upload a logo (JPEG, PNG, GIF, SVG, WebP, or AVIF). Maximum file size: 1 MB.')
                            ->image()
                            ->imageEditor()
                            ->panelLayout('grid')
                            ->preserveFilenames(false)
                            ->deletable()
                            ->maxSize(1024)
                            ->acceptedFileTypes([
                                'image/jpeg',
                                'image/png',
                                'image/gif',
                                'image/svg+xml',
                                'image/webp',
                                'image/avif',
                            ])
                            ->disk('public')
                            ->directory('partners')
                            ->required(),
                        TextInput::make('description')
                            ->prefixIcon(Heroicon::InformationCircle)
                            ->maxLength(100)
                            ->reactive()
                            ->hint(fn ($state) => strlen($state ?? '') . '/100')
                            ->columnSpanFull(),
                        Select::make('companies')
                            ->relationship('companies', 'name')
                            ->multiple()
                            ->preload()
                            ->prefixIcon(Heroicon::BuildingOffice)
                            ->required()
                            ->placeholder('Select one or more companies'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
