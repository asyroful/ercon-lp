<?php

namespace App\Filament\Resources\Companies\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name')
                            ->default(fn($record) => $record?->company?->name)
                            ->visible(fn($record) => $record !== null)
                            ->disabled()
                            ->badge()
                            ->color('success'),
                        TextEntry::make('slug')
                            ->default(fn($record) => $record?->company?->slug)
                            ->visible(fn($record) => $record !== null)
                            ->disabled()
                            ->badge()
                            ->color('warning'),
                        FileUpload::make('image_path')
                            ->label('Image')
                            ->helperText('Upload a image 3:2 (JPEG, PNG, GIF, SVG, WebP, or AVIF). Maximum file size: 2 MB.')
                            ->image()
                            ->imageEditor()
                            ->imageCropAspectRatio('3:2')
                            ->panelLayout('grid')
                            ->preserveFilenames(false)
                            ->deletable()
                            ->maxSize(2048)
                            ->acceptedFileTypes([
                                'image/jpeg',
                                'image/png',
                                'image/gif',
                                'image/svg+xml',
                                'image/webp',
                                'image/avif',
                            ])
                            ->disk('public')
                            ->directory(fn ($record) =>
                                $record && $record->id
                                    ? "company/{$record->id}/images"
                                    : "company/tmp/images"
                            )
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
