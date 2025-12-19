<?php

namespace App\Filament\Resources\Documentaries\Schemas;

use App\Models\Documentary;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class DocumentaryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(2)
                    ->schema([
                        Select::make('tab')
                            ->label('Category')
                            ->options(function () {
                                return collect(Documentary::TABS)->map(function ($label, $key) {
                                    $count = Documentary::where('tab', $key)->count();

                                    return $count >= 9
                                        ? "{$label} (max reached)"
                                        : $label;
                                });
                            })
                            ->disableOptionWhen(function ($value) {
                                if (!$value) return false;

                                return Documentary::where('tab', $value)->count() >= 9;
                            })
                            ->prefixIcon(Heroicon::Tag)
                            ->required(),
                        TextInput::make('description')
                            ->prefixIcon(Heroicon::Pencil)
                            ->maxLength(30)
                            ->reactive()
                            ->hint(fn ($state) => strlen($state ?? '') . '/30'),
                        FileUpload::make('images')
                            ->multiple()
                            ->helperText('Upload up to 7 project images 3:2 (JPEG, PNG, GIF, SVG, WebP, or AVIF). Maximum file size: 2 MB each.')
                            ->image()
                            ->imageEditor()
                            ->imageCropAspectRatio('3:2')
                            ->panelLayout('grid')
                            ->preserveFilenames(false)
                            ->deletable()
                            ->reorderable()
                            ->maxSize(2048)
                            ->maxFiles(7)
                            ->acceptedFileTypes([
                                'image/jpeg',
                                'image/png',
                                'image/gif',
                                'image/svg+xml',
                                'image/webp',
                                'image/avif',
                            ])
                            ->disk('public')
                            ->directory('documentaries')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
