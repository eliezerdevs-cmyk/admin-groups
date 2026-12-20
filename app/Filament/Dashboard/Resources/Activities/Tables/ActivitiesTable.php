<?php

namespace App\Filament\Dashboard\Resources\Activities\Tables;

use App\Filament\Dashboard\Resources\Concerns\ResourceTableActions;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ActivitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('description')
                    ->searchable(),
                IconColumn::make('active')
                    ->boolean()
                    ->searchable(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ResourceTableActions::view(),
                ResourceTableActions::edit(),
            ])
            ->toolbarActions([
                ResourceTableActions::bulkActions(),
            ]);
    }
}
