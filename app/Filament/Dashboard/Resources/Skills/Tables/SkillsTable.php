<?php

namespace App\Filament\Dashboard\Resources\Skills\Tables;

use App\Filament\Dashboard\Resources\Concerns\ResourceTableActions;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class SkillsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('description')
                    ->label('Descripción')
                    ->searchable()
                    ->limit(50)
                    ->placeholder('-'),
                IconColumn::make('active')
                    ->label('Activa')
                    ->boolean(),
                TextColumn::make('users_count')
                    ->label('Usuarios')
                    ->counts('users'),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ResourceTableActions::edit(),
            ])
            ->toolbarActions([
                ResourceTableActions::bulkActions(),
            ]);
    }
}
