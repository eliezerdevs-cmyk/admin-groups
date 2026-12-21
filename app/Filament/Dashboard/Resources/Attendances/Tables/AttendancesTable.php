<?php

namespace App\Filament\Dashboard\Resources\Attendances\Tables;

use App\Filament\Dashboard\Resources\Attendances\AttendanceResource;
use App\Models\Attendance;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AttendancesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->formatStateUsing(fn (string $state, Attendance $record): string => $record->user_display_name)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('work_date')
                    ->label('Día')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('movements_summary')
                    ->label('Movimientos')
                    ->wrap(),
                TextColumn::make('active_duration')
                    ->label('Tiempo activo')
                    ->badge()
                    ->color('success'),
            ])
            ->defaultSort('work_date', 'desc')
            ->recordActions([
                EditAction::make()
                    ->label('Movimientos')
                    ->icon('heroicon-o-clock')
                    ->color('warning')
                    ->url(fn (Attendance $record): string => AttendanceResource::getUrl('edit', [
                        'record' => $record,
                    ])),
            ]);
    }
}
