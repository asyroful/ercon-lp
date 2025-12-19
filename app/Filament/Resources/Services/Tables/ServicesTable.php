<?php

namespace App\Filament\Resources\Services\Tables;

use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\BulkActionGroup;
use App\Filament\Actions\SafeDeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Grouping\Group;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) =>
                $query
                    ->whereNull('parent_id')
                    ->with(['subServices', 'company'])
            )
            ->columns([
                TextColumn::make('title')
                    ->label('Main service')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('subServices')
                    ->bulleted()
                    ->getStateUsing(fn ($record) =>
                        $record->subServices->pluck('title')->filter()->values()->all()
                    ),
            ])
            ->filters([
                //
            ])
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
