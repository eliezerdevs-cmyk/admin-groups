<?php

namespace App\Filament\Dashboard\Resources\Attendances\Schemas;

use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ManualAttendanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Registrar movimiento')
                    ->description('El primer registro del día será una entrada; después, el sistema alternará entre salida y entrada.')
                    ->schema([
                        Select::make('user_id')
                            ->label('Usuario')
                            ->options(fn (): array => User::query()
                                ->orderBy('name')
                                ->orderBy('last_name')
                                ->get(['id', 'name', 'last_name', 'second_last_name'])
                                ->mapWithKeys(fn (User $user): array => [
                                    $user->getKey() => trim(implode(' ', array_filter([
                                        $user->name,
                                        $user->last_name,
                                        $user->second_last_name,
                                    ]))),
                                ])
                                ->all())
                            ->searchable()
                            ->required(),
                        DateTimePicker::make('occurred_at')
                            ->label('Fecha y hora')
                            ->default(now())
                            ->minDate(today())
                            ->maxDate(now())
                            ->seconds()
                            ->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
