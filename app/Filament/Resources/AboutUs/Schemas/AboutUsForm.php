<?php

namespace App\Filament\Resources\AboutUs\Schemas;

use App\Constants\RichEditorToolbar;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class AboutUsForm
{
    public static function configure(Schema $schema): Schema
    {
        $toolbarButtons = RichEditorToolbar::DEFAULT;

        return $schema
            ->components([
                Section::make()
                    ->schema([
                        RichEditor::make('vision')
                            ->toolbarButtons($toolbarButtons)
                            ->extraAttributes(['style' => 'height: 220px; overflow-y: auto;']),
                        RichEditor::make('mission')
                            ->toolbarButtons($toolbarButtons)
                            ->extraAttributes(['style' => 'height: 220px; overflow-y: auto;']),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
