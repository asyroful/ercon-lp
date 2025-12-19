<?php

namespace App\Filament\Resources\ProductClassifications\Tables;

use Filament\Actions\BulkActionGroup;
use App\Filament\Actions\SafeDeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class ProductClassificationsTable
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
                    ->width(50),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->groups([
                Group::make('line.name')
                    ->collapsible(),
            ])
            ->defaultGroup('line.name')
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
