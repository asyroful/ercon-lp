<?php

namespace App\Filament\Resources\ProductBrands\Tables;

use Filament\Actions\BulkActionGroup;
use App\Filament\Actions\SafeDeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class ProductBrandsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo_path')
                    ->getStateUsing(fn ($record) => 
                        $record->logo_path 
                            ? Storage::disk('public')->url($record->logo_path) 
                            : null
                    )
                    ->label('Logo')
                    ->width(50),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('description')
                    ->formatStateUsing(fn ($state) => strip_tags($state))
                    ->searchable()
                    ->limit(50),
            ])
            ->filters([
                //
            ])
            ->groups([
                Group::make('solution.name')
                    ->collapsible(),
            ])
            ->defaultGroup('solution.name')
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
