<?php

namespace App\Filament\Resources\Companies\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class CompaniesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Company Name'),
                ImageColumn::make('image_path')
                    ->getStateUsing(fn ($record) => 
                        $record->image_path 
                            ? Storage::disk('public')->url($record->image_path) 
                            : null
                    )
                    ->label('Image')
                    ->extraAttributes([
                        'style' => 'width: 125px; height: auto; object-fit: contain;',
                    ]),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
            ]);
    }
}
