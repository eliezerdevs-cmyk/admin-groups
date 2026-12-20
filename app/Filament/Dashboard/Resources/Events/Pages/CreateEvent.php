<?php

namespace App\Filament\Dashboard\Resources\Events\Pages;

use App\Filament\Dashboard\Resources\Events\EventResource;
use App\Filament\Dashboard\Resources\Pages\CreateResourceRecord;

class CreateEvent extends CreateResourceRecord
{
    protected static string $resource = EventResource::class;
}
