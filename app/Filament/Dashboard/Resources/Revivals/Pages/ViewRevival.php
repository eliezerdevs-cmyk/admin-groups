<?php

namespace App\Filament\Dashboard\Resources\Revivals\Pages;

use App\Filament\Dashboard\Resources\Revivals\RevivalResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewRevival extends ViewRecord
{
    protected static string $resource = RevivalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
