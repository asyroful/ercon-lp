<?php

namespace App\Filament\Resources\Partners\Tables;

use App\Filament\Actions\SafeDeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Facades\Storage;

class PartnersTable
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
                    ->extraAttributes([
                        'style' => 'width: 125px; height: auto; object-fit: contain;',
                    ]),
                TextColumn::make('description')
                    ->searchable()
                    ->limit(50),
                TextColumn::make('companies.name')
                    ->badge()
                    ->limitList(3),
            ])
            ->filters([
                SelectFilter::make('company_id')
                    ->label('Company')
                    ->relationship('companies', 'name')
                    ->searchable()
                    ->preload()
                    ->multiple(),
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
