<?php

namespace App\Filament\Resources\Careers\Tables;

use App\Enums\JobEnums;
use Carbon\Carbon;
use Filament\Actions\BulkActionGroup;
use App\Filament\Actions\SafeDeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class CareersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('position')
                    ->label('Position name')
                    ->searchable(),
                TextColumn::make('category')
                    ->formatStateUsing(fn ($state) => JobEnums::categories()[$state] ?? $state)
                    ->searchable(),
                TextColumn::make('level')
                    ->formatStateUsing(fn ($state) => JobEnums::levels()[$state] ?? $state)
                    ->searchable(),
                TextColumn::make('work_type')
                    ->formatStateUsing(fn ($state) => JobEnums::workTypes()[$state] ?? $state)
                    ->searchable(),
                TextColumn::make('deadline')
                    ->date()
                    ->sortable()
                    ->color(fn ($state) => 
                        blank($state) || Carbon::parse($state)->isFuture() ? 'success' : 'danger'
                    ),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Filter::make('open')
                    ->query(fn ($query) => 
                        $query->whereNull('deadline')
                            ->orWhere('deadline', '>=', now())
                    ),
                Filter::make('closed')
                    ->query(fn ($query) => 
                        $query->whereNotNull('deadline')
                            ->where('deadline', '<', now())
                    ),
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
