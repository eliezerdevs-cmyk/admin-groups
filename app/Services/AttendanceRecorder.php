<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendanceRecorder
{
    public function record(int $userId, Carbon $occurredAt, ?int $recordedBy, string $source): Attendance
    {
        $user = User::query()->findOrFail($userId);

        if ($occurredAt->isAfter(now())) {
            throw ValidationException::withMessages([
                'occurred_at' => 'No se puede registrar un movimiento en el futuro.',
            ]);
        }

        return DB::transaction(function () use ($user, $occurredAt, $recordedBy, $source): Attendance {
            $attendance = Attendance::query()->firstOrCreate([
                'user_id' => $user->getKey(),
                'work_date' => $occurredAt->toDateString(),
            ]);

            $attendance = Attendance::query()
                ->whereKey($attendance->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($attendance->closed_at) {
                throw ValidationException::withMessages([
                    'occurred_at' => 'La jornada ya está cerrada.',
                ]);
            }

            $lastMovement = $attendance->movements()
                ->lockForUpdate()
                ->reorder()
                ->orderByDesc('occurred_at')
                ->orderByDesc('id')
                ->first();

            if ($lastMovement && $occurredAt->lessThan($lastMovement->occurred_at)) {
                throw ValidationException::withMessages([
                    'occurred_at' => 'La hora debe ser igual o posterior al último movimiento del día.',
                ]);
            }

            $type = $lastMovement?->type === 'entry' ? 'exit' : 'entry';

            $attendance->movements()->create([
                'type' => $type,
                'occurred_at' => $occurredAt,
                'source' => $source,
                'recorded_by' => $recordedBy,
            ]);

            return $attendance->load(['user', 'movements']);
        });
    }

    public function closeExpiredAttendances(): int
    {
        $closedCount = 0;
        $today = today()->toDateString();

        Attendance::query()
            ->whereDate('work_date', '<', $today)
            ->whereNull('closed_at')
            ->whereHas('movements', function (Builder $query): void {
                $query
                    ->where('type', 'entry')
                    ->whereRaw(
                        'attendance_movements.id = (SELECT latest_movement.id FROM attendance_movements AS latest_movement WHERE latest_movement.attendance_id = attendances.id ORDER BY latest_movement.occurred_at DESC, latest_movement.id DESC LIMIT 1)'
                    );
            })
            ->select('attendances.*')
            ->chunkById(100, function ($attendances) use (&$closedCount): void {
                foreach ($attendances as $attendance) {
                    DB::transaction(function () use ($attendance, &$closedCount): void {
                        $lockedAttendance = Attendance::query()
                            ->whereKey($attendance->getKey())
                            ->lockForUpdate()
                            ->first();

                        if (! $lockedAttendance) {
                            return;
                        }

                        $lastMovement = $lockedAttendance->movements()
                            ->lockForUpdate()
                            ->reorder()
                            ->orderByDesc('occurred_at')
                            ->orderByDesc('id')
                            ->first();

                        if ($lastMovement?->type !== 'entry') {
                            return;
                        }

                        $closedAt = $lockedAttendance->work_date->copy()->addDay()->startOfDay();

                        $lockedAttendance->update([
                            'closed_at' => $closedAt,
                        ]);

                        $lockedAttendance->movements()->create([
                            'type' => 'exit',
                            'occurred_at' => $closedAt,
                            'source' => 'automatic',
                        ]);

                        $closedCount++;
                    });
                }
            });

        return $closedCount;
    }
}
