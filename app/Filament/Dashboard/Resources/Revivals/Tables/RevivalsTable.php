<?php

namespace App\Filament\Dashboard\Resources\Revivals\Tables;

use App\Filament\Dashboard\Resources\Concerns\ResourceTableActions;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RevivalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')
                    ->label('Nombre completo')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('group_church')
                    ->label('Grupo / iglesia')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('age')
                    ->label('Edad')
                    ->sortable(),
                TextColumn::make('minister')
                    ->label('Ministro')
                    ->searchable(),
                TextColumn::make('emergency_number')
                    ->label('Número de emergencia')
                    ->searchable(),
                TextColumn::make('event.name')
                    ->label('Evento')
                    ->searchable()
                    ->sortable(),
                IconColumn::make('confirmed')
                    ->label('Confirmado')
                    ->boolean(),
            ])
            ->recordActions([
                ResourceTableActions::view(),
                ResourceTableActions::edit(),
            ])
            ->toolbarActions([
                ResourceTableActions::bulkActions(
                    includeForceDelete: false,
                    includeRestore: false,
                ),
            ]);
    }
}
