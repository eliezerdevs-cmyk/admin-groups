<?php

namespace App\Filament\Dashboard\Resources\Revivals\Pages;

use App\Filament\Dashboard\Resources\Pages\CreateResourceRecord;
use App\Filament\Dashboard\Resources\Revivals\RevivalResource;

class CreateRevival extends CreateResourceRecord
{
    protected static string $resource = RevivalResource::class;

    public function getTitle(): string
    {
        return 'Registro';
    }
}
