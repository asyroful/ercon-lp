<?php

namespace App\Filament\Resources\ProductSolutions\Tables;

use Filament\Actions\BulkActionGroup;
use App\Filament\Actions\SafeDeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class ProductSolutionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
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
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('description')
                    ->formatStateUsing(fn ($state) => strip_tags($state))
                    ->searchable()
                    ->limit(50),
            ])
            ->reorderable('order')
            ->defaultSort('order')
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
