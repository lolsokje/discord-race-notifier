<?php

declare(strict_types=1);

use Illuminate\Console\Scheduling\Event;

test('notifications:trigger is scheduled every minute', function () {
    $events = Schedule::events();

    $command = array_filter($events, function (Event $event) {
        return str_contains($event->command, 'notifications:trigger');
    })[0];

    $this->assertEquals('* * * * *', $command->expression);
});
