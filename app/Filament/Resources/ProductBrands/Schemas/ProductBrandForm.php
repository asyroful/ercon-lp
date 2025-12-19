<?php

namespace App\Filament\Resources\ProductBrands\Schemas;

use App\Constants\RichEditorToolbar;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\View;
use Filament\Support\Icons\Heroicon;

class ProductBrandForm
{
    public static function configure(Schema $schema): Schema
    {
        $toolbarButtons = RichEditorToolbar::DEFAULT;

        return $schema
            ->components([
                Section::make()
                    ->columns(2)
                    ->schema([
                        TextEntry::make('slug')
                            ->default(fn($record) => $record->slug)
                            ->visible(fn($record) => $record !== null)
                            ->disabled()
                            ->badge()
                            ->color('success')
                            ->columnSpanFull(),
                        Select::make('product_solution_id')
                            ->relationship('solution', 'name')
                            ->searchable()
                            ->preload()
                            ->prefixIcon(Heroicon::PuzzlePiece)
                            ->required(),
                        TextInput::make('name')
                            ->prefixIcon(Heroicon::Pencil)
                            ->required()
                            ->unique(ignoreRecord: true),
                        TextInput::make('short_desc')
                            ->label('Short description')
                            ->prefixIcon(Heroicon::InformationCircle)
                            ->maxLength(100)
                            ->reactive()
                            ->hint(fn($state) => strlen($state ?? '') . '/100')
                            ->required()
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->maxLength(500)
                            ->reactive()
                            ->hint(fn($state) => strlen($state ?? '') . '/500')
                            ->required()
                            ->autosize()
                            ->columnSpanFull(),
                        FileUpload::make('logo_path')
                            ->label('Logo')
                            ->helperText('Upload a Brand logo (JPEG, PNG, GIF, SVG, WebP, or AVIF). Maximum file size: 1 MB.')
                            ->image()
                            ->imageEditor()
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
                            ->directory(
                                fn($record) =>
                                $record && $record->id
                                    ? "product/brands/{$record->id}/logo"
                                    : "product/brands/tmp/logo"
                            )
                            ->required(),
                        FileUpload::make('image_path')
                            ->label('Image')
                            ->helperText('Upload image 3:1 (JPEG, PNG, GIF, SVG, WebP, or AVIF). Maximum file size: 2 MB.')
                            ->image()
                            ->imageEditor()
                            ->imageCropAspectRatio('3:1')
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
                            ->directory(
                                fn($record) =>
                                $record && $record->id
                                    ? "product/brands/{$record->id}/images"
                                    : "product/brands/tmp/images"
                            )
                            ->required(),
                        TextInput::make('brochure_link')
                            ->prefixIcon(Heroicon::Link)
                            ->url()
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
                Section::make()
                    ->schema([
                        TextInput::make('tagline')
                            ->prefixIcon(Heroicon::Hashtag),
                        RichEditor::make('tagline_desc')
                            ->label('Tagline description')
                            ->json()
                            ->toolbarButtons($toolbarButtons)
                            ->extraAttributes(['style' => 'height: 220px; overflow-y: auto;'])
                            ->saveUploadedFileAttachmentsUsing(fn () => null)
                            ->columnSpanFull(),
                    ]),
                Section::make('Medias')
                    ->description('You can upload up to 3 media items (image or link)')
                    ->schema([
                        Repeater::make('medias')
                            ->relationship('medias')
                            ->maxItems(3)
                            ->orderable('order')
                            ->schema([
                                Select::make('type')
                                    ->options([
                                        'image' => 'Image',
                                        'video' => 'Video',
                                        'link'  => 'Link',
                                    ])
                                    ->required()
                                    ->reactive(),
                                FileUpload::make('path')
                                    ->label(fn ($get) =>
                                        $get('type') === 'video'
                                            ? 'Video'
                                            : 'Image'
                                    )
                                    ->helperText(function ($get) {
                                        return match ($get('type')) {
                                            'video' => 'Upload video (MP4). Maximum file size: 25 MB.',
                                            'image' => 'Upload media 16:9 (JPEG, PNG, GIF, SVG, WebP, or AVIF). Maximum file size: 1 MB.',
                                            default => null,
                                        };
                                    })
                                    ->image()
                                    ->imageEditor()
                                    ->imageCropAspectRatio(fn ($get) =>
                                        $get('type') === 'image'
                                            ? '16:9'
                                            : null
                                    )
                                    ->preserveFilenames(false)
                                    ->deletable()
                                    ->maxSize(fn ($get) =>
                                        $get('type') === 'video'
                                            ? 35840
                                            : 1024
                                    )
                                    ->acceptedFileTypes(function ($get) {
                                        return $get('type') === 'video'
                                            ? ['video/mp4']
                                            : [
                                                'image/jpeg',
                                                'image/png',
                                                'image/gif',
                                                'image/svg+xml',
                                                'image/webp',
                                                'image/avif',
                                            ];
                                    })
                                    ->disk('public')
                                    ->directory(
                                        fn($record) =>
                                        $record && $record->id
                                            ? "product/brands/{$record->id}/media"
                                            : "product/brands/tmp/media"
                                    )
                                    ->hidden(fn ($get) =>
                                        !in_array($get('type'), ['image', 'video'])
                                    )
                                    ->required(fn ($get) =>
                                        in_array($get('type'), ['image', 'video'])
                                    ),
                                TextInput::make('url')
                                    ->prefixIcon(Heroicon::Link)
                                    ->url()
                                    ->hidden(fn($get) => $get('type') !== 'link')
                                    ->required(fn($get) => $get('type') === 'link'),
                            ])
                            ->columnSpanFull()
                            ->reorderableWithDragAndDrop(false)
                            ->reorderableWithButtons()
                            ->addActionLabel('Add media')
                    ]),
                Section::make('Advantages')
                    ->description('You can upload up to 6 advantages')
                    ->schema([
                        Repeater::make('advantages')
                            ->relationship('advantages')
                            ->label('Advantage items')
                            ->schema([
                                TextInput::make('title')
                                    ->required(),
                                Textarea::make('description')
                                    ->maxLength(200)
                                    ->reactive()
                                    ->hint(fn($state) => strlen($state ?? '') . '/200')
                                    ->autosize(),
                            ])
                            ->addActionLabel('Add advantage')
                            ->maxItems(6),
                    ]),
                Section::make('Filters')
                    ->schema([
                        Repeater::make('filters')
                            ->relationship('filters')
                            ->schema([
                                TextInput::make('name')
                                    ->required(),
                                TagsInput::make('sub_filters')
                                    ->reorderable()
                                    ->placeholder('Type subfilters and press enter'),
                            ])
                            ->addActionLabel('Add filter')
                    ]),
                Section::make('Custom Sections')
                    ->description('You can add up to 5 sections')
                    ->extraAttributes([
                        'style' => 'border: 2px solid #0A419B; border-radius: 0.8rem;',
                    ])
                    ->schema([
                        Repeater::make('sections')
                            ->relationship('sections')
                            ->label('Custom sections')
                            ->maxItems(5)
                            ->orderable('order')
                            ->reorderableWithDragAndDrop(false)
                            ->reorderableWithButtons()
                            ->schema([
                                Select::make('type')
                                    ->label('Template type')
                                    ->options([
                                        1 => 'Type 1',
                                        2 => 'Type 2',
                                        3 => 'Type 3',
                                        4 => 'Type 4',
                                        5 => 'Type 5',
                                    ])
                                    ->required()
                                    ->reactive(),
                                View::make('filament.custom-section-preview')
                                    ->visible(fn(Get $get) => filled($get('type')))
                                    ->viewData(fn(Get $get) => [
                                        'type' => $get('type'),
                                    ])
                                    ->columnSpanFull(),
                                // dynamic content per template type
                                Group::make()
                                    ->schema(function (Get $get) {
                                        $type = (int) $get('type');

                                        $buttonFields = [
                                            Select::make('content.button.type')
                                                ->label('Button type')
                                                ->options([
                                                    'internal' => 'Internal Page',
                                                    'external' => 'External Link',
                                                ])
                                                ->reactive(),

                                            TextInput::make('content.button.title')
                                                ->label('Button title')
                                                ->maxLength(15)
                                                ->reactive()
                                                ->hint(fn($state) => strlen($state ?? '') . '/15')
                                                ->visible(fn($get) => filled($get('content.button.type'))),

                                            Select::make('content.button.target')
                                                ->label('Internal page')
                                                ->options([
                                                    '/' => 'Home',
                                                    '/about-us' => 'About Us',
                                                    '/projects' => 'Projects',
                                                    '/services' => 'Services',
                                                    '/careers' => 'Career',
                                                    '/contact' => 'Contact',
                                                ])
                                                ->searchable()
                                                ->visible(fn($get) => $get('content.button.type') === 'internal')
                                                ->required(fn($get) => $get('content.button.type') === 'internal'),

                                            TextInput::make('content.button.url')
                                                ->label('External URL')
                                                ->url()
                                                ->visible(fn($get) => $get('content.button.type') === 'external')
                                                ->required(fn($get) => $get('content.button.type') === 'external'),
                                        ];

                                        return match ($type) {
                                            1, 2 => [
                                                TextInput::make('content.subtitle')
                                                    ->label('Subtitle')
                                                    ->maxLength(100)
                                                    ->reactive()
                                                    ->hint(fn($state) => strlen($state ?? '') . '/100'),
                                                TextInput::make('content.title')
                                                    ->label('Title')
                                                    ->maxLength(200)
                                                    ->reactive()
                                                    ->hint(fn($state) => strlen($state ?? '') . '/200'),
                                                RichEditor::make('content.description')
                                                    ->label('Description')
                                                    ->json()
                                                    ->toolbarButtons(RichEditorToolbar::DEFAULT)
                                                    ->extraAttributes(['style' => 'height: 220px; overflow-y: auto;'])
                                                    ->saveUploadedFileAttachmentsUsing(fn () => null)
                                                    ->columnSpanFull(),
                                                FileUpload::make('content.images')
                                                    ->label('Images')
                                                    ->multiple()
                                                    ->maxFiles(2)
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
                                                    ->directory(
                                                        fn($record) =>
                                                        $record && $record->id
                                                            ? "product/brands/{$record->id}/sections"
                                                            : "product/brands/tmp/sections"
                                                    )
                                                    ->required()
                                                    ->helperText('1 image → 3:2, 2 images → 2:3'),
                                                Fieldset::make('Button')
                                                    ->schema($buttonFields)
                                                    ->columns(2),
                                            ],
                                            3 => [
                                                Repeater::make('content.sections')
                                                    ->label('Sections')
                                                    ->helperText('Exactly 2 sections are required')
                                                    ->minItems(2)
                                                    ->maxItems(2)
                                                    ->schema([
                                                        TextInput::make('subtitle')
                                                            ->maxLength(100)
                                                            ->reactive()
                                                            ->hint(fn($state) => strlen($state ?? '') . '/100'),
                                                        TextInput::make('title')
                                                            ->maxLength(200)
                                                            ->reactive()
                                                            ->hint(fn($state) => strlen($state ?? '') . '/200'),
                                                        RichEditor::make('description')
                                                            ->json()
                                                            ->toolbarButtons(RichEditorToolbar::DEFAULT)
                                                            ->extraAttributes(['style' => 'height: 220px; overflow-y: auto;'])
                                                            ->saveUploadedFileAttachmentsUsing(fn () => null)
                                                            ->columnSpanFull(),
                                                        FileUpload::make('image')
                                                            ->image()
                                                            ->imageEditor()
                                                            ->imageCropAspectRatio('16:9')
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
                                                            ->directory(
                                                                fn($record) =>
                                                                $record && $record->id
                                                                    ? "product/brands/{$record->id}/sections"
                                                                    : "product/brands/tmp/sections"
                                                            )
                                                            ->required(),
                                                        Fieldset::make('Button')
                                                            ->schema($buttonFields)
                                                            ->columns(2),
                                                    ])
                                                    ->addActionLabel('Add section')
                                            ],
                                            4, 5 => [
                                                TextInput::make('content.subtitle')
                                                    ->maxLength(100)
                                                    ->reactive()
                                                    ->hint(fn($state) => strlen($state ?? '') . '/100'),
                                                TextInput::make('content.title')
                                                    ->maxLength(200)
                                                    ->reactive()
                                                    ->hint(fn($state) => strlen($state ?? '') . '/200'),
                                                RichEditor::make('content.description')
                                                    ->label('Description')
                                                    ->json()
                                                    ->toolbarButtons(RichEditorToolbar::DEFAULT)
                                                    ->extraAttributes(['style' => 'height: 220px; overflow-y: auto;'])
                                                    ->saveUploadedFileAttachmentsUsing(fn () => null)
                                                    ->columnSpanFull(),
                                                Repeater::make($type === 4 ? 'content.carousel' : 'content.grid')
                                                    ->label($type === 4 ? 'Carousel items' : 'Sections')
                                                    ->helperText($type === 4 ? 'You can add 1–7 items.' : 'You can add 3-4 sections')
                                                    ->minItems($type === 4 ? 1 : 3)
                                                    ->maxItems($type === 4 ? 7 : 4)
                                                    ->defaultItems(1)
                                                    ->schema([
                                                        TextInput::make('subtitle')
                                                            ->maxLength(100)
                                                            ->reactive()
                                                            ->hint(fn($state) => strlen($state ?? '') . '/100'),
                                                        TextInput::make('title')
                                                            ->maxLength(200)
                                                            ->reactive()
                                                            ->hint(fn($state) => strlen($state ?? '') . '/200'),
                                                        RichEditor::make('description')
                                                            ->json()
                                                            ->toolbarButtons(RichEditorToolbar::DEFAULT)
                                                            ->extraAttributes(['style' => 'height: 220px; overflow-y: auto;'])
                                                            ->saveUploadedFileAttachmentsUsing(fn () => null)
                                                            ->columnSpanFull(),
                                                        FileUpload::make('image')
                                                            ->label('Image')
                                                            ->image()
                                                            ->imageEditor()
                                                            ->imageCropAspectRatio($type === 4 ? '16:9' : '1:1')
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
                                                            ->directory(
                                                                fn($record) =>
                                                                $record && $record->id
                                                                    ? "product/brands/{$record->id}/sections"
                                                                    : "product/brands/tmp/sections"
                                                            )
                                                            ->required(),
                                                        Fieldset::make('Button')
                                                            ->schema($buttonFields)
                                                            ->columns(2),
                                                    ])
                                                    ->addActionLabel($type === 4 ? 'Add carousel item' : 'Add section')
                                            ],
                                            default => [
                                                Placeholder::make('hint')
                                                    ->content('Select a template type to configure content.')
                                                    ->extraAttributes([
                                                        'style' => 'color: #FF7F00',
                                                    ])
                                            ],
                                        };
                                    })
                                    ->columnSpanFull(),
                            ])
                            ->addActionLabel('Add custom section')
                    ])
                    ->columnSpanFull()
            ]);
    }
}
