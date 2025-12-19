<?php

namespace App\Filament\Resources\CompanyDetails\Schemas;

use App\Models\ProductSolution;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class CompanyDetailForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('company.name')
                    ->label('Company')
                    ->default(fn ($record) => $record?->company?->name)
                    ->visible(fn ($record) => $record !== null)
                    ->disabled()
                    ->badge()
                    ->color('success'),
                Section::make('Hero Section')
                    ->columns(2)
                    ->schema([
                        TextInput::make('hero_title')
                            ->label('Title')
                            ->prefixIcon(Heroicon::Pencil)
                            ->maxLength(50)
                            ->reactive()
                            ->hint(fn ($state) => strlen($state ?? '') . '/50')
                            ->required(),
                        TextInput::make('profile_link')
                            ->label('Company Profile link')
                            ->prefixIcon(Heroicon::Link)
                            ->url(),
                        Textarea::make('hero_description')
                            ->label('Description')
                            ->maxLength(500)
                            ->reactive()
                            ->hint(fn ($state) => strlen($state ?? '') . '/500')
                            ->required()
                            ->autosize()
                            ->columnSpanFull(),
                        FileUpload::make('hero_images')
                            ->label('Images')
                            ->multiple()
                            ->helperText('Upload 2 images 3:4 (JPEG, PNG, GIF, SVG, WebP, or AVIF). Maximum file size: 1 MB each.')
                            ->image()
                            ->imageEditor()
                            ->imageCropAspectRatio('3:4')
                            ->panelLayout('grid')
                            ->reorderable()
                            ->preserveFilenames(false)
                            ->deletable()
                            ->maxSize(1024)
                            ->minFiles(2)
                            ->maxFiles(2)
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
                                $record && $record->company_id
                                    ? "company/{$record->company_id}/images"
                                    : "company/tmp/images"
                            )
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
                Section::make()
                    ->columns(2)
                    ->schema([
                        Select::make('featured_projects')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->options(fn ($record) =>
                                $record?->company?->projects()->pluck('name', 'projects.id') ?? []
                            )
                            ->afterStateHydrated(fn ($set, $record) =>
                                $set('featured_projects', $record?->company?->projects()
                                    ->wherePivot('is_featured', true)
                                    ->pluck('projects.id') ?? [])
                            )
                            ->afterStateUpdated(fn ($state, $record) => 
                                $record?->company?->projects()->updateExistingPivot(
                                    $record->company?->projects()->pluck('projects.id'),
                                    ['is_featured' => false]
                                ) && $record->company?->projects()->syncWithPivotValues($state, ['is_featured' => true], false)
                            )
                            ->placeholder('Select one or more projects (if available)')
                            ->helperText('Select which projects should be featured on this page.'),
                        Select::make('product_solutions')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->options(ProductSolution::pluck('name', 'id'))
                            ->afterStateHydrated(function ($set, $record) {
                                if (! $record?->company) return;
                                $set('product_solutions', $record->company->productSolutions()->pluck('product_solutions.id')->toArray());
                            })
                            ->afterStateUpdated(function ($state, $record) {
                                if (! $record?->company) return;
                                $record->company->productSolutions()->sync($state ?? []);
                            })
                            ->placeholder('Select one or more product solutions')
                            ->helperText('Select which product solutions belong to this company.'),
                    ])
                    ->columnSpanFull(),
                Section::make('Custom Section')
                    ->columns(2)
                    ->schema([
                        Toggle::make('has_custom_section')
                            ->label('Show custom section')
                            ->default(false)
                            ->reactive()
                            ->live()
                            ->columnSpanFull(),
                        TextInput::make('custom_title')
                            ->label('Title')
                            ->prefixIcon(Heroicon::Pencil)
                            ->maxLength(50)
                            ->reactive()
                            ->hint(fn ($state) => strlen($state ?? '') . '/50')
                            ->required(fn ($get) => $get('has_custom_section')),
                        TextInput::make('custom_description')
                            ->label('Description')
                            ->prefixIcon(Heroicon::InformationCircle)
                            ->maxLength(100)
                            ->reactive()
                            ->hint(fn ($state) => strlen($state ?? '') . '/100'),
                        FileUpload::make('custom_image')
                            ->label('Image')
                            ->helperText('Upload a image 3:2 (JPEG, PNG, GIF, SVG, WebP, or AVIF). Maximum file size: 1 MB.')
                            ->image()
                            ->imageEditor()
                            ->imageCropAspectRatio('3:2')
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
                            ->directory(fn ($record) =>
                                $record && $record->company_id
                                    ? "company/{$record->company_id}/images"
                                    : "company/tmp/images"
                            )
                            ->required(fn ($get) => $get('has_custom_section'))
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
