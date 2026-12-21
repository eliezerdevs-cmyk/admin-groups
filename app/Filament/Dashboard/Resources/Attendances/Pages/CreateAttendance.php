<?php

namespace App\Filament\Dashboard\Resources\Attendances\Pages;

use App\Filament\Dashboard\Resources\Attendances\AttendanceResource;
use App\Filament\Dashboard\Resources\Attendances\Schemas\ManualAttendanceForm;
use App\Filament\Dashboard\Resources\Pages\CreateResourceRecord;
use App\Models\Attendance;
use App\Services\AttendanceRecorder;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Illuminate\Support\Carbon;

class CreateAttendance extends CreateResourceRecord
{
    protected static string $resource = AttendanceResource::class;

    public function form(Schema $schema): Schema
    {
        return ManualAttendanceForm::configure($schema);
    }

    protected function handleRecordCreation(array $data): Attendance
    {
        return app(AttendanceRecorder::class)->record(
            (int) $data['user_id'],
            Carbon::parse($data['occurred_at']),
            (int) auth()->id(),
            'manual',
        );
    }

    protected function getCreatedNotification(): ?Notification
    {
        $movement = $this->record->movements->last();
        $movementLabel = $movement->type === 'entry' ? 'Entrada' : 'Salida';

        return Notification::make()
            ->success()
            ->title("{$movementLabel} registrada")
            ->body("{$this->record->user_display_name} · {$movement->occurred_at->format('H:i')}");
    }
}
