<?php

namespace App\Filament\Resources\ProductLists\Schemas;

use App\Constants\RichEditorToolbar;
use App\Enums\FileNameEnums;
use App\Models\ProductBrandFilter;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Icons\Heroicon;

class ProductListForm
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
                            ->default(fn ($record) => $record->slug)
                            ->visible(fn ($record) => $record !== null)
                            ->disabled()
                            ->badge()
                            ->color('success')
                            ->columnSpanFull(),
                        Select::make('product_brand_id')
                            ->relationship('brand', 'name')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->label('Product brand')
                            ->prefixIcon(Heroicon::Tag)
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('product_brand_filter_id', null);
                                $set('sub_filters', []);
                            })
                            ->required(),
                        TextInput::make('name')
                            ->prefixIcon(Heroicon::Pencil)
                            ->required(),
                        TextInput::make('short_desc')
                            ->label('Short description')
                            ->prefixIcon(Heroicon::InformationCircle)
                            ->maxLength(100)
                            ->reactive()
                            ->hint(fn ($state) => strlen($state ?? '') . '/100')
                            ->required()
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->maxLength(800)
                            ->reactive()
                            ->hint(fn ($state) => strlen($state ?? '') . '/800')
                            ->required()
                            ->columnSpanFull()
                            ->autosize(),
                        Select::make('product_brand_filter_id')
                            ->label('Filter')
                            ->options(fn (Get $get) => 
                                ProductBrandFilter::when($get('product_brand_id'), function ($query, $brandId) {
                                    return $query->where('product_brand_id', $brandId);
                                })->pluck('name', 'id')
                            )
                            ->required(fn (Get $get) => 
                                ProductBrandFilter::where('product_brand_id', $get('product_brand_id'))->exists()
                            )
                            ->disabled(fn (Get $get) => 
                                !$get('product_brand_id') ||
                                !ProductBrandFilter::where('product_brand_id', $get('product_brand_id'))->exists()
                            )
                            ->reactive()
                            ->afterStateUpdated(fn ($state, callable $set) => $set('sub_filters', []))
                            ->preload(),
                        Select::make('sub_filters')
                            ->multiple()
                            ->options(fn (Get $get) =>
                                collect(ProductBrandFilter::find($get('product_brand_filter_id'))?->sub_filters ?? [])
                                    ->mapWithKeys(fn ($val) => [$val => $val])
                            )
                            ->required(fn (Get $get) =>
                                filled(ProductBrandFilter::find($get('product_brand_filter_id'))?->sub_filters)
                            )
                            ->disabled(fn (Get $get) =>
                                blank(ProductBrandFilter::find($get('product_brand_filter_id'))?->sub_filters)
                            )
                            ->reactive()
                            ->placeholder('Select one or more sub-filters'),
                        FileUpload::make('images')
                            ->multiple()
                            ->helperText('Upload up to 7 product images 1:1 (JPEG, PNG, GIF, SVG, WebP, or AVIF). Maximum file size: 1 MB each.')
                            ->image()
                            ->imageEditor()
                            ->imageCropAspectRatio('1:1')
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
                                    ? "product/lists/{$record->id}/images"
                                    : "product/lists/tmp/images"
                            )
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
                Section::make('Details')
                    ->schema([
                        RichEditor::make('details')
                            ->toolbarButtons($toolbarButtons)
                            ->extraAttributes(['style' => 'height: 220px; overflow-y: auto;'])
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
                Section::make('Medias')
                    ->description('You can upload up to 9 media items (image or video link)')
                    ->schema([
                        Repeater::make('medias')
                            ->relationship('medias')
                            ->maxItems(9)
                            ->orderable('order')
                            ->schema([
                                TextInput::make('title')
                                    ->prefixIcon(Heroicon::Pencil)
                                    ->required(),
                                Select::make('type')
                                    ->options([
                                        'image' => 'Image',
                                        'link'  => 'Link',
                                    ])
                                    ->required()
                                    ->reactive(),
                                FileUpload::make('image_path')
                                    ->label('Image')
                                    ->helperText('Upload media 16:9 (JPEG, PNG, GIF, SVG, WebP, or AVIF). Maximum file size: 1 MB.')
                                    ->image()
                                    ->imageEditor()
                                    ->imageCropAspectRatio('16:9')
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
                                            ? "product/lists/{$record->id}/media"
                                            : "product/lists/tmp/media"
                                    )
                                    ->hidden(fn ($get) => $get('type') !== 'image')
                                    ->required(fn ($get) => $get('type') === 'image'),
                                TextInput::make('url')
                                    ->prefixIcon(Heroicon::Link)
                                    ->url()
                                    ->hidden(fn ($get) => $get('type') !== 'link')
                                    ->required(fn ($get) => $get('type') === 'link'),
                            ])
                            ->columns(2)
                            ->columnSpanFull()
                            ->reorderableWithDragAndDrop(false)
                            ->reorderableWithButtons()
                            ->addActionLabel('Add media')
                    ])
                    ->columnSpanFull(),
                Section::make('Downloadable Files')
                    ->description('You can upload up to 9 downloadable files')
                    ->schema([
                        Repeater::make('files')
                            ->relationship('files')
                            ->reorderableWithDragAndDrop(false)
                            ->columns(2)
                            ->addActionLabel('Add file')
                            ->defaultItems(3)
                            ->maxItems(9)
                            ->schema([
                                Select::make('name')
                                    ->options(FileNameEnums::name())
                                    ->live()
                                    ->prefixIcon(Heroicon::Tag)
                                    ->required(),
                                TextInput::make('custom_name')
                                    ->required(fn (Get $get) => $get('name') === 'Other')
                                    ->hidden(fn (Get $get): bool => $get('name') !== 'Other'),
                                TextInput::make('file_type')
                                    ->prefixIcon(Heroicon::Document)
                                    ->required(),
                                TextInput::make('link')
                                    ->label('Link')
                                    ->prefixIcon(Heroicon::Link)
                                    ->url()
                                    ->required()
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
