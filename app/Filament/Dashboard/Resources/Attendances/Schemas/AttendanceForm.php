<?php

namespace App\Filament\Dashboard\Resources\Attendances\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AttendanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Resumen de asistencia')
                    ->schema([
                        TextInput::make('user_display_name')
                            ->label('Usuario')
                            ->disabled()
                            ->dehydrated(false),
                        DatePicker::make('work_date')
                            ->label('Día')
                            ->displayFormat('d/m/Y')
                            ->disabled()
                            ->dehydrated(false),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
