<?php

namespace App\Filament\Resources\ProductClassifications\Schemas;

use App\Constants\RichEditorToolbar;
use App\Models\ProductLine;
use App\Models\ProductLineSpecKey;
use App\Models\ProductList;
use Filament\Schemas\Components\Fieldset;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Icons\Heroicon;

class ProductClassificationForm
{
    public static function configure(Schema $schema): Schema
    {
        $toolbarButtons = RichEditorToolbar::DEFAULT;

        return $schema
            ->components([
                Section::make('')
                    ->columns(2)
                    ->schema([
                        Select::make('product_line_id')
                            ->relationship('line', 'name')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->label('Product line')
                            ->prefixIcon(Heroicon::Folder)
                            ->required(),
                        Select::make('product_list_id')
                            ->label('Product list')
                            ->options(function (Get $get) {
                                $lineId = $get('product_line_id');

                                if (!$lineId) return [];

                                $brandId = ProductLine::where('id', $lineId)->value('product_brand_id');

                                if (!$brandId) return [];

                                return ProductList::where('product_brand_id', $brandId)
                                    ->orderBy('name')
                                    ->pluck('name', 'id');
                            })
                            ->searchable()
                            ->preload()
                            ->reactive()
                            ->prefixIcon(Heroicon::ListBullet)
                            ->disabled(fn (Get $get) => !$get('product_line_id')),
                        TextInput::make('name')
                            ->prefixIcon(Heroicon::Pencil)
                            ->required(),
                        TextInput::make('brochure_link')
                            ->prefixIcon(Heroicon::Link)
                            ->url(),
                        Fieldset::make('Specifications')
                            ->columns(2)
                            ->schema(function (Get $get) {
                                $lineId = $get('product_line_id');
                                if (!$lineId) return [];

                                $specKeys = ProductLineSpecKey::where('product_line_id', $lineId)
                                    ->get(['id', 'name']);

                                return $specKeys->map(fn($key) => 
                                    Textarea::make("spec_values.{$key->id}")
                                        ->label($key->name)
                                        ->rows(3)
                                        ->placeholder('Optional — leave blank if not used'),
                                )->toArray();
                            })
                            ->dehydrateStateUsing(fn ($state) => is_array($state) ? $state : [])
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Image')
                            ->helperText('Upload image 3:2 (JPEG, PNG, GIF, SVG, WebP, or AVIF). Maximum file size: 500 KB.')
                            ->image()
                            ->imageEditor()
                            ->imageCropAspectRatio('3:2')
                            ->preserveFilenames(false)
                            ->deletable()
                            ->maxSize(512)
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
                                    ? "product/classifications/{$record->id}/images"
                                    : "product/classifications/tmp/images"
                            )
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
