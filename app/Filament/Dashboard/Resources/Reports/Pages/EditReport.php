<?php

namespace App\Filament\Dashboard\Resources\Reports\Pages;

use App\Filament\Dashboard\Resources\Pages\EditResourceRecord;
use App\Filament\Dashboard\Resources\Reports\ReportResource;
use Filament\Actions\ViewAction;

class EditReport extends EditResourceRecord
{
    protected static string $resource = ReportResource::class;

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
