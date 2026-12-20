<?php

namespace App\Filament\Dashboard\Resources\Revivals\Pages;

use App\Filament\Dashboard\Resources\Concerns\ResourceTableActions;
use App\Filament\Dashboard\Resources\Revivals\RevivalResource;
use Filament\Resources\Pages\ViewRecord;

class ViewRevival extends ViewRecord
{
    protected static string $resource = RevivalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ResourceTableActions::edit(),
        ];
    }
}
