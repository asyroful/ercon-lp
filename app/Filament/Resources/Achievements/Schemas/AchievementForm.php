<?php

namespace App\Filament\Resources\Achievements\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class AchievementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextInput::make('title')
                            ->prefixIcon(Heroicon::Pencil)
                            ->maxLength(100)
                            ->reactive()
                            ->hint(fn ($state) => strlen($state ?? '') . '/100')
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Image')
                            ->helperText('Upload a image 1:1 (JPEG, PNG, GIF, SVG, WebP, or AVIF). Maximum file size: 1 MB.')
                            ->image()
                            ->imageEditor()
                            ->imageCropAspectRatio('1:1')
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
                            ->directory('achievements')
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
