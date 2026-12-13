<?php

namespace App\Filament\Dashboard\Resources\Events\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class EventInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->label('Nombre'),
                TextEntry::make('description')
                    ->label('Descripción')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('start_date')
                    ->label('Fecha y hora de inicio')
                    ->dateTime(),
                TextEntry::make('end_date')
                    ->label('Fecha y hora de fin')
                    ->dateTime(),
                IconEntry::make('is_closed')
                    ->label('Evento cerrado')
                    ->boolean(),
                IconEntry::make('is_cancelled')
                    ->label('Evento cancelado')
                    ->boolean(),
            ]);
    }
}
