<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;


/*
|--------------------------------------------------------------------------
| Default Laravel Inspire Command
|--------------------------------------------------------------------------
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


/*
|--------------------------------------------------------------------------
| CyberShield - Delete Expired Access Requests
|--------------------------------------------------------------------------
|
| Access requests remain visible for 2 days after their approved
| access period expires.
|
| The cleanup command checks every hour and removes eligible records.
|
*/

Schedule::command('access-requests:delete-expired')
    ->hourly()
    ->withoutOverlapping();