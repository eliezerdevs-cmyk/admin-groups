<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class AttendanceMovement extends Model
{
    protected $fillable = [
        'attendance_id',
        'type',
        'occurred_at',
        'source',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'occurred_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(fn (AttendanceMovement $movement) => $movement->validateSequence());
        static::deleting(fn (AttendanceMovement $movement) => $movement->validateSequence(isDeleting: true));
    }

    public function attendance(): BelongsTo
    {
        return $this->belongsTo(Attendance::class);
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    private function validateSequence(bool $isDeleting = false): void
    {
        $attendance = $this->attendance;

        if (! $attendance || ! $this->occurred_at) {
            return;
        }

        $isMidnightAutoClose = $this->source === 'automatic'
            && $this->type === 'exit'
            && $this->occurred_at->equalTo($attendance->work_date->copy()->addDay()->startOfDay());

        if (
            $this->occurred_at->toDateString() !== $attendance->work_date->toDateString()
            && ! $isMidnightAutoClose
        ) {
            throw ValidationException::withMessages([
                'occurred_at' => 'El movimiento debe pertenecer al mismo día de asistencia.',
            ]);
        }

        $query = $attendance->movements();

        if ($this->exists) {
            $query->where('id', '!=', $this->getKey());
        }

        $movements = $query->get(['id', 'type', 'occurred_at'])
            ->map(fn (AttendanceMovement $movement): array => [
                'id' => $movement->getKey(),
                'type' => $movement->type,
                'occurred_at' => $movement->occurred_at,
            ])
            ->all();

        if (! $isDeleting) {
            $movements[] = [
                'id' => $this->getKey() ?? PHP_INT_MAX,
                'type' => $this->type,
                'occurred_at' => $this->occurred_at,
            ];
        }

        usort($movements, function (array $left, array $right): int {
            if ($left['occurred_at']->equalTo($right['occurred_at'])) {
                return $left['id'] <=> $right['id'];
            }

            return $left['occurred_at']->lessThan($right['occurred_at']) ? -1 : 1;
        });

        $expectedType = 'entry';

        foreach ($movements as $movement) {
            if ($movement['type'] !== $expectedType) {
                throw ValidationException::withMessages([
                    'type' => 'Los movimientos deben alternarse comenzando con una entrada.',
                ]);
            }

            $expectedType = $expectedType === 'entry' ? 'exit' : 'entry';
        }
    }
}
