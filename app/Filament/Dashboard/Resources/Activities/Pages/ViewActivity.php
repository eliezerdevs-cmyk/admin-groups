<?php

namespace App\Filament\Dashboard\Resources\Activities\Pages;

use App\Filament\Dashboard\Resources\Activities\ActivityResource;
use App\Filament\Dashboard\Resources\Concerns\ResourceTableActions;
use Filament\Resources\Pages\ViewRecord;

class ViewActivity extends ViewRecord
{
    protected static string $resource = ActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ResourceTableActions::edit(),
        ];
    }
}
