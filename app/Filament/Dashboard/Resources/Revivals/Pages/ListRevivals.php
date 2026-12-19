<?php

namespace App\Filament\Dashboard\Resources\Revivals\Pages;

use App\Filament\Dashboard\Resources\Revivals\RevivalResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRevivals extends ListRecords
{
    protected static string $resource = RevivalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
