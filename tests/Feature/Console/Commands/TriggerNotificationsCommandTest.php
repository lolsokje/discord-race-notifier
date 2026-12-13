<?php

declare(strict_types=1);

use App\Console\Commands\TriggerNotificationsCommand;
use App\Jobs\SendSessionNotificationJob;
use App\Models\NotificationTarget;
use App\Models\Round;
use App\Models\Series;
use App\Models\Session;
use Illuminate\Support\Collection;

mutates(TriggerNotificationsCommand::class);

test('schedules the correct notifications', function () {
    Queue::fake();

    $this->travelTo('2026-01-01 08:00:00');

    $series = Series::factory()->create(['notification_minutes' => 15]);

    $round = Round::factory()
        ->for($series)
        ->create();

    Session::factory()
        ->for($round)
        ->create(['starts_at' => '2026-01-01 08:15:00']);

    NotificationTarget::factory()
        ->for($series)
        ->create();

    $this->artisan('notifications:trigger')
        ->assertOk();

    Queue::assertPushedOn('notifications', SendSessionNotificationJob::class);
});

test('does nothing when no sessions are scheduled', function () {
    Queue::fake();

    $this->travelTo('2026-01-01 08:00:00');

    [$seriesOne, $seriesTwo] = Series::factory(2)->create(['notification_minutes' => 15]);

    [$roundOne, $roundTwo] = Round::factory(2)
        ->sequence(
            ['series_id' => $seriesOne->id],
            ['series_id' => $seriesTwo->id],
        )
        ->create();

    $session = Session::factory()
        ->for($roundTwo)
        ->create(['starts_at' => '2026-01-01 08:15:00']);

    NotificationTarget::factory(2)
        ->sequence(
            ['series_id' => $seriesOne->id],
            ['series_id' => $seriesTwo->id],
        )
        ->create();

    $this->artisan('notifications:trigger')
        ->assertOk();

    Queue::assertPushedOnce(SendSessionNotificationJob::class);

    $this->assertTrue($session->is(getJobSession()));
});

test('does nothing when no targets have been configured', function () {
    Queue::fake();

    $this->travelTo('2026-01-01 08:00:00');

    // $series = Series::factory()->create(['notification_minutes' => 15]);
    // $round = Round::factory()
    //     ->for($series)
    //     ->create();
    //
    // Session::factory()
    //     ->for($round)
    //     ->create(['starts_at' => '2026-01-01 08:15:00']);

    [$seriesOne, $seriesTwo] = Series::factory(2)->create(['notification_minutes' => 15]);

    [$roundOne, $roundTwo] = Round::factory(2)
        ->sequence(
            ['series_id' => $seriesOne->id],
            ['series_id' => $seriesTwo->id],
        )
        ->create();

    [$sessionOne, $sessionTwo] = Session::factory(2)
        ->sequence(
            ['round_id' => $roundOne->id],
            ['round_id' => $roundTwo->id],
        )
        ->create(['starts_at' => '2026-01-01 08:15:00']);

    NotificationTarget::factory()
        ->for($seriesTwo)
        ->create();

    $this->artisan('notifications:trigger')
        ->assertOk();

    Queue::assertPushedOnce(SendSessionNotificationJob::class);

    $this->assertTrue($sessionTwo->is(getJobSession()));
});

test('does not sent duplicate notifications', function () {
    Queue::fake();

    $this->travelTo('2026-01-01 08:00:00');

    $series = Series::factory()->create([
        'notification_minutes' => 15,
    ]);

    $round = Round::factory()
        ->for($series)
        ->create();

    /** @var Collection<int, Session> $sessions */
    $sessions = Session::factory(2)
        ->for($round)
        ->sequence(
            ['notification_sent_at' => now()],
            ['notification_sent_at' => null],
        )
        ->create([
            'starts_at' => '2026-01-01 08:15:00',
        ]);

    NotificationTarget::factory()
        ->for($series)
        ->create();

    $this->artisan('notifications:trigger')
        ->assertOk();

    Queue::assertPushedOnce(SendSessionNotificationJob::class);

    $this->assertTrue($sessions->last()->is(getJobSession()));
});

function getJobSession(): Session
{
    $jobs = Queue::pushedJobs();

    $job = $jobs[SendSessionNotificationJob::class][0]['job'];

    $reflection = new ReflectionClass(SendSessionNotificationJob::class);

    /** @var Session $jobSession */
    $jobSession = $reflection->getProperty('session')->getValue($job);

    return $jobSession;
}
