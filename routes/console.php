<?php

use Illuminate\Support\Facades\Schedule;

// Every minute: drain the queue (shared hosting cron fires schedule:run every minute)
Schedule::command('queue:work --stop-when-empty --queue=default')
    ->everyMinute()
    ->withoutOverlapping();
