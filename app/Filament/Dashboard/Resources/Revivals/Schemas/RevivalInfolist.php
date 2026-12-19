<?php

namespace App\Filament\Dashboard\Resources\Revivals\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class RevivalInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('full_name')
                    ->label('Nombre completo'),
                TextEntry::make('group_church')
                    ->label('Grupo / iglesia'),
                TextEntry::make('age')
                    ->label('Edad'),
                TextEntry::make('minister')
                    ->label('Ministro'),
                TextEntry::make('emergency_number')
                    ->label('Número de emergencia'),
                TextEntry::make('event.name')
                    ->label('Evento'),
                IconEntry::make('confirmed')
                    ->label('Confirmado')
                    ->boolean(),
            ]);
    }
}
