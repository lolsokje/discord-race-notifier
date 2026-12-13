<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schedule;

Schedule::at('03:00')->command('sessions:purge');

Schedule::at('03:05')->command('calendars:sync');

Schedule::everyMinute()->command('notifications:trigger');
