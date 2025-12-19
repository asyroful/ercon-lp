<?php

namespace App\Filament\Resources\Journeys\Tables;

use App\Filament\Actions\SafeDeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Illuminate\Support\Facades\Storage;

class JourneysTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('year')
                    ->sortable(),
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('description')
                    ->limit(60)
                    ->searchable(),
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
                SafeDeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
