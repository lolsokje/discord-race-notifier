<?php

declare(strict_types=1);

namespace App\Value;

use Carbon\CarbonImmutable;
use InvalidArgumentException;
use Mattmy\ICalendar\Event;

final readonly class CalendarEvent
{
    private function __construct(
        public string $uid,
        public EventDetails $details,
        public string $description,
        public CarbonImmutable $startsAt,
        public CarbonImmutable $endsAt,
        public bool $allDay,
    ) {}

    public static function fromCalendarEvent(Event $event): self
    {
        if (! $event->uid || ! $event->summary || ! $event->description || ! $event->startsAt || ! $event->endsAt) {
            throw new InvalidArgumentException('Could not parse event');
        }

        return new self(
            uid: $event->uid,
            details: EventDetails::fromEventSummary($event->summary),
            description: $event->description,
            startsAt: $event->startsAt,
            endsAt: $event->endsAt,
            allDay: $event->allDay,
        );
    }
}
