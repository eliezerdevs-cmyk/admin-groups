<?php

namespace App\Filament\Dashboard\Resources\Revivals\Pages;

use App\Filament\Dashboard\Resources\Pages\EditResourceRecord;
use App\Filament\Dashboard\Resources\Revivals\RevivalResource;
use Filament\Actions\ViewAction;

class EditRevival extends EditResourceRecord
{
    protected static string $resource = RevivalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make()->color('gray'),
            $this->makeDeleteAction(),
        ];
    }
}
