<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Attendance extends Model
{
    protected $fillable = [
        'user_id',
        'work_date',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'work_date' => 'date',
            'closed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function movements(): HasMany
    {
        return $this->hasMany(AttendanceMovement::class)
            ->orderBy('occurred_at')
            ->orderBy('id');
    }

    public function getUserDisplayNameAttribute(): string
    {
        return trim(implode(' ', array_filter([
            $this->user?->name,
            $this->user?->last_name,
            $this->user?->second_last_name,
        ])));
    }

    public function getMovementsSummaryAttribute(): string
    {
        return $this->movements
            ->map(function (AttendanceMovement $movement): string {
                $label = $movement->type === 'entry' ? 'Entrada' : 'Salida';
                $time = $movement->source === 'automatic'
                    ? $movement->occurred_at->format('d/m H:i')
                    : $movement->occurred_at->format('H:i');
                $source = match ($movement->source) {
                    'qr' => ' (QR)',
                    'automatic' => ' (automática)',
                    default => '',
                };

                return "{$label}: {$time}{$source}";
            })
            ->implode(' · ');
    }

    public function getActiveDurationAttribute(): string
    {
        $seconds = 0;
        $activeSince = null;

        foreach ($this->movements as $movement) {
            if ($movement->type === 'entry') {
                $activeSince = $movement->occurred_at;

                continue;
            }

            if ($activeSince) {
                $seconds += max(0, (int) round($movement->occurred_at->diffInSeconds($activeSince, true)));
                $activeSince = null;
            }
        }

        if ($activeSince) {
            $activeUntil = $this->closed_at
                ?? ($this->work_date->isToday()
                    ? now()
                    : $this->work_date->copy()->addDay()->startOfDay());

            $seconds += max(0, (int) round($activeUntil->diffInSeconds($activeSince, true)));
        }

        return sprintf(
            '%02d:%02d:%02d',
            intdiv($seconds, 3600),
            intdiv($seconds % 3600, 60),
            $seconds % 60,
        );
    }
}
