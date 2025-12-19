<?php

namespace App\Filament\Resources\Journeys\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;

class JourneyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(2)
                    ->schema([
                        TextInput::make('year')
                            ->prefixIcon(Heroicon::Calendar)
                            ->numeric()
                            ->minValue(1995)
                            ->maxValue(date('Y'))
                            ->required(),
                        TextInput::make('title')
                            ->prefixIcon(Heroicon::Pencil)
                            ->maxLength(50)
                            ->reactive()
                            ->required()
                            ->hint(fn ($state) => strlen($state ?? '') . '/50'),
                        Textarea::make('description')
                            ->maxLength(500)
                            ->reactive()
                            ->hint(fn ($state) => strlen($state ?? '') . '/500')
                            ->autosize()
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Image')
                            ->helperText('Upload a image 3:2 (JPEG, PNG, GIF, SVG, WebP, or AVIF). Maximum file size: 1 MB.')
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
                            ->directory('journeys')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull()
            ]);
    }
}
