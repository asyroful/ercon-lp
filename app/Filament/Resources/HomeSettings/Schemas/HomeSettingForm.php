<?php

namespace App\Filament\Resources\HomeSettings\Schemas;

use App\Models\Project;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class HomeSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        Repeater::make('backgrounds')
                            ->label('Background Images')
                            ->minItems(1)
                            ->maxItems(3)
                            ->schema([
                                Select::make('type')
                                    ->options([
                                        'image' => 'Image',
                                        'video' => 'Video',
                                        'link'  => 'Link',
                                    ])
                                    ->default('image')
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
                                            'image' => 'Upload image 12:5 (JPEG, PNG, GIF, SVG, WebP, AVIF). Maximum file size: 2 MB.',
                                            default => null,
                                        };
                                    })
                                    ->image()
                                    ->imageEditor()
                                    ->imageCropAspectRatio(fn ($get) =>
                                        $get('type') === 'image'
                                            ? '12:5'
                                            : null
                                    )
                                    ->preserveFilenames(false)
                                    ->deletable()
                                    ->maxSize(fn ($get) =>
                                        $get('type') === 'video'
                                            ? 25600
                                            : 2048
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
                                    ->directory('home/backgrounds')
                                    ->hidden(fn ($get) =>
                                        !in_array($get('type'), ['image', 'video'])
                                    )
                                    ->required(fn ($get) =>
                                        in_array($get('type'), ['image', 'video'])
                                    ),
                                TextInput::make('url')
                                    ->prefixIcon(Heroicon::Link)
                                    ->url()
                                    ->hidden(fn ($get) => $get('type') !== 'link')
                                    ->required(fn ($get) => $get('type') === 'link'),
                            ])
                            ->columnSpanFull()
                            ->reorderableWithDragAndDrop(false)
                            ->reorderableWithButtons()
                            ->addActionLabel('Add background image'),
                        Select::make('projects')
                            ->label('Projects to Show on Home')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->options(Project::pluck('name', 'id'))
                            ->afterStateHydrated(function ($set) {
                                $set('projects', Project::where('show_at_home', true)->pluck('id')->toArray());
                            })
                            ->afterStateUpdated(function ($state) {
                                Project::where('show_at_home', true)->update(['show_at_home' => false]);
                                if (!empty($state)) {
                                    Project::whereIn('id', $state)->update(['show_at_home' => true]);
                                }
                            })
                            ->helperText('Select which projects should appear on the homepage.'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
