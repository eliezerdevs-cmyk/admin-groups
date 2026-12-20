<?php

namespace App\Filament\Dashboard\Resources\Events\Pages;

use App\Filament\Dashboard\Resources\Events\EventResource;
use App\Filament\Dashboard\Resources\Pages\EditResourceRecord;
use Filament\Actions\ViewAction;

class EditEvent extends EditResourceRecord
{
    protected static string $resource = EventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make()->color('gray'),
            $this->makeDeleteAction(),
            $this->makeForceDeleteAction(),
            $this->makeRestoreAction(),
        ];
    }
}
