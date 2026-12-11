<?php

declare(strict_types=1);

use App\Value\CalendarEvent;
use App\Value\EventDetails;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Mattmy\ICalendar\Event;
use Sabre\VObject\Component\VCalendar;
use Sabre\VObject\Component\VEvent;

mutates(CalendarEvent::class);

test('parses the event', function (
    ?string $missing,
) {
    $reflection = new ReflectionClass(Event::class);
    $properties = $reflection->getProperties();

    $params = [];

    $component = new VEvent(
        root: new VCalendar,
        name: '',
    );

    foreach ($properties as $property) {
        $type = $property->getType();
        $name = $type->getName();

        if ($type->allowsNull()) {
            $value = null;
        } elseif ($name === 'bool') {
            $value = false;
        } elseif ($name === Collection::class) {
            $value = new Collection;
        } elseif ($name === 'array') {
            $value = [];
        } elseif ($name === VEvent::class) {
            $value = $component;
        }

        $params[$property->getName()] = $value;
    }

    $params['uid'] = 'testing';
    $params['summary'] = 'F1 — Australian Grand Prix — Race';
    $params['description'] = 'Free practice description';
    $params['startsAt'] = new CarbonImmutable('2026-01-01 08:00:00');
    $params['endsAt'] = new CarbonImmutable('2026-01-01 10:00:00');
    $params['allDay'] = false;

    if ($missing) {
        $params[$missing] = null;
    }

    $instance = new Event(...$params);

    if ($missing) {
        $this->assertThrows(
            test: fn () => CalendarEvent::fromCalendarEvent($instance),
            expectedClass: InvalidArgumentException::class,
        );
    } else {
        $result = CalendarEvent::fromCalendarEvent($instance);

        $this->assertIsString('testing-F1-20260101080000@testing.io', $result->uid);
        $this->assertInstanceOf(EventDetails::class, $result->details);
        $this->assertEquals('Free practice description', $result->description);
        $this->assertEquals('2026-01-01 08:00:00', $result->startsAt->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-01-01 10:00:00', $result->endsAt->format('Y-m-d H:i:s'));
        $this->assertFalse($result->allDay);
    }
})->with([
    ['missing' => null],
    ['missing' => 'uid'],
    ['missing' => 'summary'],
    ['missing' => 'description'],
    ['missing' => 'startsAt'],
    ['missing' => 'endsAt'],
]);
