<?php

namespace App\Filament\Dashboard\Resources\Activities\Pages;

use App\Filament\Dashboard\Resources\Activities\ActivityResource;
use App\Filament\Dashboard\Resources\Pages\EditResourceRecord;
use Filament\Actions\ViewAction;

class EditActivity extends EditResourceRecord
{
    protected static string $resource = ActivityResource::class;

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
