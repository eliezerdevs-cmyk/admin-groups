<?php

namespace App\Filament\Dashboard\Resources\Attendances\Pages;

use App\Filament\Dashboard\Resources\Attendances\AttendanceResource;
use App\Models\Attendance;
use App\Models\User;
use App\Services\AttendanceRecorder;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Gate;

class ListAttendances extends ListRecords
{
    protected static string $resource = AttendanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('manualAttendance')
                ->label('Registrar movimiento')
                ->icon('heroicon-o-clock')
                ->color('success')
                ->url(AttendanceResource::getUrl('create'))
                ->visible(fn (): bool => AttendanceResource::canCreate()),
            Action::make('scanQr')
                ->label('Marcar con QR')
                ->icon('heroicon-o-camera')
                ->color('info')
                ->modalHeading('Escanear código QR')
                ->modalContent(view('filament.dashboard.resources.attendances.qr-scanner'))
                ->modalSubmitAction(false)
                ->modalCancelActionLabel('Cerrar')
                ->visible(fn (): bool => AttendanceResource::canCreate()),
        ];
    }

    public function recordQrAttendance(string $code): bool
    {
        Gate::authorize('create', Attendance::class);

        $userId = filter_var(trim($code), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        if ($userId === false) {
            Notification::make()
                ->danger()
                ->title('Código QR inválido')
                ->body('El código debe contener el ID numérico de un usuario.')
                ->send();

            return false;
        }

        $user = User::query()->find($userId);

        if (! $user) {
            Notification::make()
                ->danger()
                ->title('Usuario no encontrado')
                ->body('No existe un usuario activo con ese ID.')
                ->send();

            return false;
        }

        $attendance = app(AttendanceRecorder::class)->record(
            (int) $user->getKey(),
            now(),
            (int) auth()->id(),
            'qr',
        );
        $movement = $attendance->movements->last();
        $movementLabel = $movement->type === 'entry' ? 'Entrada' : 'Salida';

        Notification::make()
            ->success()
            ->title("{$movementLabel} registrada")
            ->body("{$attendance->user_display_name} · {$movement->occurred_at->format('H:i')}")
            ->send();

        return true;
    }
}
