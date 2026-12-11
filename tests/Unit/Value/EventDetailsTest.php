<?php

declare(strict_types=1);

use App\Enums\SessionType;
use App\Value\EventDetails;

mutates(EventDetails::class);

test('parses the summary', function () {
    $summary = 'F1    —     Australian Grand    Prix    —   Race';

    $details = EventDetails::fromEventSummary($summary);

    $this->assertEquals('F1', $details->series);
    $this->assertEquals('Australian Grand Prix', $details->event);
    $this->assertEquals('Race', $details->session);
    $this->assertEquals(SessionType::RACE, $details->sessionType);
});
