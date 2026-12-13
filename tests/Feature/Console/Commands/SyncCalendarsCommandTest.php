<?php

declare(strict_types=1);

use App\Console\Commands\SyncCalendarsCommand;
use App\Jobs\ParseCalendarJob;
use App\Models\Series;
use Illuminate\Support\Facades\Queue;

mutates(SyncCalendarsCommand::class);

test('dispatches sync jobs for all series', function () {
    Queue::fake();

    Series::factory(3)->create();

    $this->artisan('calendars:sync')
        ->assertOk();

    Queue::assertPushedTimes(ParseCalendarJob::class, 3);
});
