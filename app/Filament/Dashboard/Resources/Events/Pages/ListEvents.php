<?php

namespace App\Filament\Dashboard\Resources\Events\Pages;

use App\Filament\Dashboard\Resources\Concerns\ResourceTableActions;
use App\Filament\Dashboard\Resources\Events\EventResource;
use Filament\Resources\Pages\ListRecords;

class ListEvents extends ListRecords
{
    protected static string $resource = EventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ResourceTableActions::create(),
        ];
    }
}
