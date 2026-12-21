<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\AttendanceRecorder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_movements_alternate_and_active_time_sums_all_intervals(): void
    {
        Carbon::setTestNow('2026-12-19 18:00:00');
        $user = User::factory()->create();
        $recorder = app(AttendanceRecorder::class);

        $recorder->record($user->id, $this->time('2026-12-19 08:00:00'), null, 'manual');
        $recorder->record($user->id, $this->time('2026-12-19 12:00:00'), null, 'manual');
        $recorder->record($user->id, $this->time('2026-12-19 13:00:00'), null, 'qr');
        $attendance = $recorder->record(
            $user->id,
            $this->time('2026-12-19 17:00:00'),
            null,
            'manual',
        );

        $this->assertSame(
            ['entry', 'exit', 'entry', 'exit'],
            $attendance->movements->pluck('type')->all(),
        );
        $this->assertSame('08:00:00', $attendance->active_duration);
        $this->assertSame($user->id, $attendance->user->id);
    }

    public function test_open_day_is_closed_at_midnight_and_the_next_day_starts_fresh(): void
    {
        Carbon::setTestNow('2026-12-20 00:00:00');
        $user = User::factory()->create();
        $recorder = app(AttendanceRecorder::class);
        $previousDay = $recorder->record(
            $user->id,
            $this->time('2026-12-19 08:00:00'),
            null,
            'manual',
        );

        $this->assertSame(1, $recorder->closeExpiredAttendances());

        $previousDay = $previousDay->fresh(['movements']);
        $automaticExit = $previousDay->movements->last();

        $this->assertSame('exit', $automaticExit->type);
        $this->assertSame('automatic', $automaticExit->source);
        $this->assertSame('2026-12-20 00:00:00', $automaticExit->occurred_at->toDateTimeString());
        $this->assertSame('2026-12-20 00:00:00', $previousDay->closed_at->toDateTimeString());
        $this->assertSame('16:00:00', $previousDay->active_duration);

        Carbon::setTestNow('2026-12-20 09:00:00');
        $nextDay = $recorder->record(
            $user->id,
            $this->time('2026-12-20 09:00:00'),
            null,
            'qr',
        );

        $this->assertNotSame($previousDay->id, $nextDay->id);
        $this->assertSame(['entry'], $nextDay->movements->pluck('type')->all());
    }

    public function test_a_movement_cannot_be_recorded_before_the_previous_movement(): void
    {
        Carbon::setTestNow('2026-12-19 12:00:00');
        $user = User::factory()->create();
        $recorder = app(AttendanceRecorder::class);
        $recorder->record($user->id, $this->time('2026-12-19 08:00:00'), null, 'manual');

        $this->expectException(ValidationException::class);

        $recorder->record($user->id, $this->time('2026-12-19 07:59:00'), null, 'manual');
    }

    private function time(string $value): Carbon
    {
        return Carbon::parse($value, config('app.timezone'));
    }
}
