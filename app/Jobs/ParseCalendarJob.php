<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Series;
use App\Value\CalendarEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\Attributes\WithoutRelations;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Mattmy\ICalendar\Event;
use Mattmy\ICalendar\Facades\ICalendar;

final class ParseCalendarJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        #[WithoutRelations]
        private readonly Series $series,
    ) {}

    public function handle(): void
    {
        $calendarUrl = $this->series->calendar_url;

        $response = Http::get($calendarUrl);

        $calendar = ICalendar::read($response->body());

        $calendar->events()
            ->filter(fn (Event $event) => ! $event->isAllDay())
            ->map(fn (Event $event) => CalendarEvent::fromCalendarEvent($event))
            ->each(function (CalendarEvent $calendarEvent) {
                $round = $this->series
                    ->rounds()
                    ->firstOrCreate([
                        'name' => $calendarEvent->details->event,
                    ]);

                $round->sessions()->updateOrCreate(
                    ['uid' => $calendarEvent->uid],
                    [
                        'name' => $calendarEvent->details->session,
                        'starts_at' => $calendarEvent->startsAt,
                        'ends_at' => $calendarEvent->endsAt,
                        'type' => $calendarEvent->details->sessionType,
                    ]
                );
            });
    }
}
