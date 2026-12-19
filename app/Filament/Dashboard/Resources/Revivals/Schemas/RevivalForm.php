<?php

namespace App\Filament\Dashboard\Resources\Revivals\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class RevivalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('full_name')
                    ->label('Nombre completo')
                    ->required()
                    ->maxLength(255),
                TextInput::make('group_church')
                    ->label('Grupo / iglesia')
                    ->required()
                    ->maxLength(255),
                TextInput::make('age')
                    ->label('Edad')
                    ->numeric()
                    ->minValue(0)
                    ->required(),
                TextInput::make('minister')
                    ->label('Ministro')
                    ->required()
                    ->maxLength(255),
                TextInput::make('emergency_number')
                    ->label('Número de emergencia')
                    ->tel()
                    ->required()
                    ->maxLength(255),
                Select::make('event_id')
                    ->label('Evento')
                    ->relationship('event', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Toggle::make('confirmed')
                    ->label('Confirmado')
                    ->default(false)
                    ->required(),
            ]);
    }
}
