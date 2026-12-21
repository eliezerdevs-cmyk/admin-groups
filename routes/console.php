<?php

use App\Services\AttendanceRecorder;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(fn () => app(AttendanceRecorder::class)->closeExpiredAttendances())
    ->dailyAt('00:00')
    ->name('attendances.close-expired');
