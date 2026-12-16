<?php

namespace App\Filament\Dashboard\Resources\Events\Schemas;

use App\Models\Activity;
use Closure;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Carbon;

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
                            ->helperText('El evento debe iniciar y terminar en la misma fecha.')
                            ->required(),
                        DateTimePicker::make('end_date')
                            ->label('Fecha y hora de fin')
                            ->required()
                            ->afterOrEqual('start_date')
                            ->rules([
                                fn (Get $get): Closure => function (string $attribute, mixed $value, Closure $fail) use ($get): void {
                                    $startDate = $get('start_date');

                                    if (! $startDate || ! $value) {
                                        return;
                                    }

                                    $start = Carbon::make($startDate);
                                    $end = Carbon::make($value);

                                    if ($start && $end && ! $start->isSameDay($end)) {
                                        $fail('La fecha de inicio y la fecha de fin deben ser el mismo día.');
                                    }
                                },
                            ]),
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
