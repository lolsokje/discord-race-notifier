<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\CalendarSyncStatus;
use App\Models\Series;
use App\Models\Session;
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
use Sentry;
use Throwable;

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

        $this->series->update([
            'sync_status' => CalendarSyncStatus::SYNCING,
        ]);

        try {
            $response = Http::get($calendarUrl);

            $calendar = ICalendar::read($response->body());

            $calendar->events()
                ->filter(fn (Event $event) => ! $event->isAllDay())
                ->map(fn (Event $event) => CalendarEvent::fromCalendarEvent($event))
                ->filter(fn (CalendarEvent $event) => ! $event->startsAt->isPast())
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

            foreach ($this->series->rounds as $round) {
                /** @var Session $firstSession */
                $firstSession = $round->sessions->first();
                /** @var Session $lastSession */
                $lastSession = $round->sessions->last();

                $round->update([
                    'start_date' => $firstSession->starts_at->format('Y-m-d'),
                    'end_date' => $lastSession->ends_at->format('Y-m-d'),
                ]);
            }

            $this->series->update([
                'sync_status' => CalendarSyncStatus::SYNCED,
                'synced_at' => now(),
            ]);
        } catch (Throwable $e) {
            Sentry::captureException($e);

            $this->series->update([
                'sync_status' => CalendarSyncStatus::FAILED,
                'sync_error' => $e->getMessage(),
            ]);
        }
    }
}
