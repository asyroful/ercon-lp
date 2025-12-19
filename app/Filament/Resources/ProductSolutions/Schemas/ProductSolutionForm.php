<?php

namespace App\Filament\Resources\ProductSolutions\Schemas;

use App\Constants\RichEditorToolbar;
use App\Models\Project;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;

class ProductSolutionForm
{
    public static function configure(Schema $schema): Schema
    {
        $toolbarButtons = RichEditorToolbar::DEFAULT;

        return $schema
            ->components([
                Section::make('')
                    ->schema([
                        TextEntry::make('slug')
                            ->default(fn ($record) => $record->slug)
                            ->visible(fn ($record) => $record !== null)
                            ->disabled()
                            ->badge()
                            ->color('success'),
                        TextInput::make('name')
                            ->prefixIcon(Heroicon::PuzzlePiece)
                            ->required(),
                        RichEditor::make('description')
                            ->required()
                            ->toolbarButtons($toolbarButtons)
                            ->extraAttributes(['style' => 'height: 220px; overflow-y: auto;']),
                        Select::make('featured_projects')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->options(fn ($record) =>
                                $record?->projects()->pluck('name', 'projects.id') ?? []
                            )
                            ->afterStateHydrated(fn ($set, $record) =>
                                $set('featured_projects', $record?->projects()
                                    ->wherePivot('is_featured', true)
                                    ->pluck('projects.id') ?? [])
                            )
                            ->afterStateUpdated(fn ($state, $record) => 
                                $record?->projects()->updateExistingPivot(
                                    $record->projects()->pluck('projects.id'),
                                    ['is_featured' => false]
                                ) && $record->projects()->syncWithPivotValues($state, ['is_featured' => true], false)
                            )
                            ->placeholder('Select one or more projects (if available)')
                            ->helperText('Select which projects should be featured on this page.'),
                        FileUpload::make('image_path')
                            ->label('Image')
                            ->helperText('Upload a Product Solution image 3:2 (JPEG, PNG, GIF, SVG, WebP, or AVIF). Maximum file size: 1 MB.')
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
                                $record && $record->id
                                    ? "product/solutions/{$record->id}/image"
                                    : "product/solutions/tmp/image"
                            )
                            ->required(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
