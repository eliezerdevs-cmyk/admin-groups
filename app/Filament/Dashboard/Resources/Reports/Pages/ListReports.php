<?php

namespace App\Filament\Dashboard\Resources\Reports\Pages;

use App\Filament\Dashboard\Resources\Concerns\ResourceTableActions;
use App\Filament\Dashboard\Resources\Reports\ReportResource;
use Filament\Resources\Pages\ListRecords;

class ListReports extends ListRecords
{
    protected static string $resource = ReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ResourceTableActions::create(),
        ];
    }
}
