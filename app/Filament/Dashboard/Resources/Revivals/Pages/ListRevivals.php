<?php

namespace App\Filament\Dashboard\Resources\Revivals\Pages;

use App\Filament\Dashboard\Resources\Concerns\ResourceTableActions;
use App\Filament\Dashboard\Resources\Revivals\RevivalResource;
use Filament\Resources\Pages\ListRecords;

class ListRevivals extends ListRecords
{
    protected static string $resource = RevivalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ResourceTableActions::create()->label('Registrar'),
        ];
    }
}
