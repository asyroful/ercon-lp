<?php

namespace App\Filament\Resources\ProductLines\Tables;

use Filament\Actions\BulkActionGroup;
use App\Filament\Actions\SafeDeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class ProductLinesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('specKeys.name')
                    ->bulleted()
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->groups([
                Group::make('brand.name')
                    ->collapsible(),
            ])
            ->defaultGroup('brand.name')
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
