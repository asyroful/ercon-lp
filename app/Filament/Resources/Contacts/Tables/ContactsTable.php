<?php

namespace App\Filament\Resources\Contacts\Tables;

use Filament\Actions\BulkActionGroup;
use App\Filament\Actions\SafeDeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;

class ContactsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('phone')
                    ->searchable(),
                TextColumn::make('address')
                    ->searchable()
                    ->limit(30),
                TextColumn::make('categoryContact.name')
                    ->label('Category')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->modifyQueryUsing(fn ($query) => $query->with('company'))
            ->groups([
                Group::make('company_id')
                    ->label('Company')
                    ->getTitleFromRecordUsing(fn ($record) => $record->company->name)
                    ->collapsible(),
            ])
            ->defaultGroup('company_id')
            ->defaultSort('company_id', 'asc')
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
