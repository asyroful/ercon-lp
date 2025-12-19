<?php

namespace App\Filament\Resources\Documentaries\Tables;

use App\Filament\Actions\SafeDeleteAction;
use App\Models\Documentary;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;

class DocumentariesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('description')
                    ->searchable(),
                TextColumn::make('images_count')
                    ->numeric()
                    ->state(fn($record) => count($record->images ?? []))
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->groups([
                Group::make('tab')
                    ->label('Category')
                    ->getTitleFromRecordUsing(fn($record) => Documentary::TABS[$record->tab] ?? '-')
                    ->collapsible(),
            ])
            ->defaultGroup('tab')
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
