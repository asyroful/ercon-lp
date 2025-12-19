<?php

namespace App\Filament\Resources\Careers\Schemas;

use App\Constants\RichEditorToolbar;
use App\Enums\JobEnums;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;

class CareerForm
{
    public static function configure(Schema $schema): Schema
    {
        $toolbarButtons = RichEditorToolbar::DEFAULT;

        return $schema
            ->components([
                Grid::make()
                    ->columns(1)
                    ->schema([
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
                                TextInput::make('position')
                                    ->label('Position name')
                                    ->prefixIcon(Heroicon::Hashtag)
                                    ->required(),
                                Select::make('category')
                                    ->options(JobEnums::categories())
                                    ->default('fulltime')
                                    ->prefixIcon(Heroicon::User)
                                    ->required(),
                                Select::make('level')
                                    ->options(JobEnums::levels())
                                    ->default('senior')
                                    ->prefixIcon(Heroicon::Briefcase)
                                    ->required(),
                                TextInput::make('minimal_requirement')
                                    ->prefixIcon(Heroicon::Briefcase)
                                    ->placeholder('Example: Minimum 5th Semester'),
                                RichEditor::make('job_description')
                                    ->required()
                                    ->toolbarButtons($toolbarButtons)
                                    ->extraAttributes(['style' => 'height: 250px; overflow-y: auto;']),
                                RichEditor::make('qualification')
                                    ->required()
                                    ->toolbarButtons($toolbarButtons)
                                    ->extraAttributes(['style' => 'height: 250px; overflow-y: auto;']),
                                Select::make('work_type')
                                    ->options(JobEnums::workTypes())
                                    ->default('onsite')
                                    ->prefixIcon(Heroicon::MapPin)
                                    ->required(),
                                TextInput::make('location')
                                    ->prefixIcon(Heroicon::MapPin),
                            ]),
                        Flex::make([
                            Section::make()
                                ->schema([
                                    TextInput::make('salary_min')
                                        ->label('Salary MIN')
                                        ->numeric()
                                        ->prefix('Rp')
                                        ->minValue(0)
                                        ->step(1000),
                                    TextInput::make('salary_max')
                                        ->label('Salary MAX')
                                        ->numeric()
                                        ->prefix('Rp')
                                        ->minValue(0)
                                        ->step(1000),
                                ]),
                            Section::make()
                                ->schema([
                                    Select::make('company_id')
                                        ->label('Company')
                                        ->relationship('company', 'name')
                                        ->prefixIcon(Heroicon::BuildingOffice)
                                        ->searchable()
                                        ->preload()
                                        ->required(),
                                    DatePicker::make('deadline')
                                        ->prefixIcon(Heroicon::Calendar),
                                ]),
                        ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
