<?php

namespace App\Filament\Dashboard\Resources\Attendances\Pages;

use App\Filament\Dashboard\Resources\Attendances\AttendanceResource;
use App\Filament\Dashboard\Resources\Pages\EditResourceRecord;

class EditAttendance extends EditResourceRecord
{
    protected static string $resource = AttendanceResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function getFormActions(): array
    {
        return [];
    }
}
