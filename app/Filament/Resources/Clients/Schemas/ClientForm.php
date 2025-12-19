<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        FileUpload::make('logo_path')
                            ->label('Logo')
                            ->helperText('Upload a logo 3:2 (JPEG, PNG, GIF, SVG, WebP, or AVIF). Maximum file size: 1 MB.')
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
                            ->directory('clients')
                            ->required(),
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
