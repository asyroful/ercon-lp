<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Constants\RichEditorToolbar;
use App\Enums\ProjectEnums;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        $toolbarButtons = RichEditorToolbar::WITH_ATTACH_FILE;

        return $schema
            ->components([
                Section::make()
                    ->columns(2)
                    ->schema([
                        Toggle::make('is_maintenance')
                            ->label('Maintenance')
                            ->default(false)
                            ->required(),
                        Toggle::make('is_featured')
                            ->label('Featured Project')
                            ->required(),
                        TextInput::make('name')
                            ->prefixIcon(Heroicon::Pencil)
                            ->required(),
                        Select::make('status')
                            ->options(ProjectEnums::status())
                            ->default('completed')
                            ->prefixIcon(Heroicon::CheckBadge)
                            ->required(),
                        Select::make('building_type_id')
                            ->relationship('buildingType', 'name')
                            ->searchable()
                            ->preload()
                            ->reactive()
                            ->label('Building type')
                            ->prefixIcon(Heroicon::BuildingOffice2)
                            ->required(),
                        Select::make('companies')
                            ->relationship('companies', 'name')
                            ->multiple()
                            ->preload()
                            ->label('Companies')
                            ->prefixIcon(Heroicon::BuildingOffice)
                            ->required()
                            ->placeholder('Select one or more companies'),
                        TextInput::make('short_desc')
                            ->label('Short description')
                            ->prefixIcon(Heroicon::InformationCircle)
                            ->maxLength(100)
                            ->reactive()
                            ->hint(fn ($state) => strlen($state ?? '') . '/100')
                            ->columnSpanFull()
                            ->required(),
                        Textarea::make('summary')
                            ->maxLength(1000)
                            ->reactive()
                            ->hint(fn ($state) => strlen($state ?? '') . '/1000')
                            ->required()
                            ->columnSpanFull()
                            ->autosize(),
                    ])
                    ->columnSpanFull(),
                Section::make()
                    ->columns(2)
                    ->schema([
                        TextInput::make('client')
                            ->prefixIcon(Heroicon::UserGroup)
                            ->required(),
                        TextInput::make('scale')
                            ->prefixIcon(Heroicon::Scale)
                            ->required(),
                        Select::make('area')
                            ->searchable()
                            ->options(ProjectEnums::areas())
                            ->prefixIcon(Heroicon::GlobeAsiaAustralia)
                            ->required(),
                        TextInput::make('location')
                            ->prefixIcon(Heroicon::MapPin)
                            ->required(),
                        TextInput::make('year')
                            ->label('Year')
                            ->prefixIcon(Heroicon::Calendar)
                            ->numeric()
                            ->minValue(1995)
                            ->maxValue(date('Y'))
                            ->required(),
                        Select::make('productSolutions')
                            ->relationship('productSolutions', 'name')
                            ->multiple()
                            ->preload()
                            ->label('Product solutions')
                            ->prefixIcon(Heroicon::PuzzlePiece)
                            ->placeholder('Select one or more solutions (if available)'),
                        Textarea::make('scope_of_works')
                            ->maxLength(100)
                            ->reactive()
                            ->hint(fn ($state) => strlen($state ?? '') . '/100')
                            ->columnSpanFull()
                            ->autosize(),
                    ])
                    ->columnSpanFull(),
                Section::make()
                    ->schema([
                        FileUpload::make('images')
                            ->multiple()
                            ->helperText('Upload up to 7 project images 16:9 (JPEG, PNG, GIF, SVG, WebP, or AVIF). Maximum file size: 1 MB each.')
                            ->image()
                            ->imageEditor()
                            ->imageCropAspectRatio('16:9')
                            ->panelLayout('grid')
                            ->reorderable()
                            ->preserveFilenames(false)
                            ->deletable()
                            ->maxSize(1024)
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
                            ->directory(fn ($record) =>
                                $record && $record->id
                                    ? "project/{$record->id}/images"
                                    : "project/tmp/images"
                            )
                            ->columnSpanFull(),
                        RichEditor::make('details')
                            ->toolbarButtons($toolbarButtons)
                            ->extraAttributes(['style' => 'height: 300px; overflow-y: auto;'])
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory(fn ($record) =>
                                $record && $record->id
                                    ? "project/{$record->id}/images/details"
                                    : "project/tmp/images/details"
                            )
                            ->fileAttachmentsVisibility('public')
                            ->fileAttachmentsMaxSize(1024)
                            ->fileAttachmentsAcceptedFileTypes([
                                'image/jpeg',
                                'image/png',
                                'image/gif',
                                'image/svg+xml',
                                'image/webp',
                                'image/avif',
                            ])
                            ->helperText('Upload 3:1 images only (JPEG, PNG, GIF, SVG, WebP, or AVIF). Maximum file size: 1 MB each.'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
