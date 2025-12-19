<?php

namespace App\Filament\Resources\Projects\Tables;

use App\Enums\ProjectEnums;
use Filament\Actions\BulkActionGroup;
use App\Filament\Actions\SafeDeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                ToggleColumn::make('is_maintenance')
                    ->label('Maintenance'),
                TextColumn::make('area')
                    ->formatStateUsing(fn ($state) => ProjectEnums::areas()[$state] ?? $state)
                    ->searchable(),
                TextColumn::make('location')
                    ->searchable(),
                TextColumn::make('year')
                    ->searchable(),
                ToggleColumn::make('is_featured')
                    ->label('Featured Project'),
                TextColumn::make('companies.name')
                    ->bulleted()
                    ->searchable(),
                TextColumn::make('productSolutions.name')
                    ->bulleted()
                    ->searchable(),
            ])
            ->filters([
                Filter::make('is_maintenance')
                    ->label('Maintenance')
                    ->query(fn ($query) => $query->where('is_maintenance', true)),
                Filter::make('is_featured')
                    ->label('Featured Project')
                    ->query(fn ($query) => $query->where('is_featured', true)),
                SelectFilter::make('company_id')
                    ->label('Company')
                    ->relationship('companies', 'name')
                    ->searchable()
                    ->preload()
                    ->multiple(),
                SelectFilter::make('productSolutions')
                    ->label('Product Solutions')
                    ->relationship('productSolutions', 'name')
                    ->searchable()
                    ->preload()
                    ->multiple(),
            ])
            ->groups([
                Group::make('buildingType.name')
                    ->collapsible(),
            ])
            ->defaultGroup('buildingType.name')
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
