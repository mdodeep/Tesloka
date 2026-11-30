<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('exams:expire-unpaid-registrations')
    ->everyMinute()
    ->withoutOverlapping();

Schedule::command('exams:activate-scheduled-sessions')
    ->everyMinute()
    ->withoutOverlapping();
