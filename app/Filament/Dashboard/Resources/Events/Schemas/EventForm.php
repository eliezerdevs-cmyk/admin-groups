<?php

namespace App\Filament\Dashboard\Resources\Events\Schemas;

use App\Models\Activity;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del evento')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('description')
                            ->label('Descripción')
                            ->rows(4),
                        Select::make('activity_id')
                            ->label('Actividad')
                            ->options(fn (): array => Activity::query()
                                ->where('active', true)
                                ->orderBy('name')
                                ->pluck('name', 'id')
                                ->all())
                            ->searchable()
                            ->required(),
                        DateTimePicker::make('start_date')
                            ->label('Fecha y hora de inicio')
                            ->required(),
                        DateTimePicker::make('end_date')
                            ->label('Fecha y hora de fin')
                            ->required()
                            ->afterOrEqual('start_date'),
                        Toggle::make('is_closed')
                            ->label('Evento cerrado')
                            ->default(false)
                            ->required(),
                        Toggle::make('is_cancelled')
                            ->label('Evento cancelado')
                            ->default(false)
                            ->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
