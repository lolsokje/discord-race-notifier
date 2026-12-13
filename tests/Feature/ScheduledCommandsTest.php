<?php

declare(strict_types=1);

use Illuminate\Console\Scheduling\Event;

test('notifications:trigger is scheduled every minute', function () {
    $events = Schedule::events();

    $command = array_filter($events, function (Event $event) {
        return str_contains($event->command, 'notifications:trigger');
    });
    $command = array_first($command);

    $this->assertEquals('* * * * *', $command->expression);
});

test('sessions:purge is scheduled at the start of the day', function () {
    $events = Schedule::events();

    $command = array_filter($events, function (Event $event) {
        return str_contains($event->command, 'sessions:purge');
    });
    $command = array_first($command);

    $this->assertEquals('0 3 * * *', $command->expression);
});

test('calendars:sync is scheduled at the start of the day', function () {
    $events = Schedule::events();

    $command = array_filter($events, function (Event $event) {
        return str_contains($event->command, 'calendars:sync');
    });
    $command = array_first($command);

    $this->assertEquals('5 3 * * *', $command->expression);
});
