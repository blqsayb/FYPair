<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| FYPair scheduled tasks
|--------------------------------------------------------------------------
|
| On Windows, keep a console open running `php artisan schedule:work`.
| In production (Linux cron): * * * * * php artisan schedule:run.
|
*/

Schedule::command('fypair:send-deadline-reminders')->dailyAt('08:00');
