<?php

declare(strict_types=1);

use App\Enums\CalendarSyncStatus;
use App\Enums\SessionType;
use App\Jobs\ParseCalendarJob;
use App\Models\Round;
use App\Models\Series;
use App\Models\Session;
use GuzzleHttp\Psr7\Response as GuzzleResponse;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Response as LaravelResponse;
use Illuminate\Support\Facades\Http;

mutates(ParseCalendarJob::class);

beforeEach(function () {
    $body = file_get_contents(base_path('tests/resources/ics/calendar.ics'));

    Http::shouldReceive('get')
        ->andReturn(new LaravelResponse(new GuzzleResponse(body: $body)));
});

test('creates new rounds and sessions ignoring all day events', function () {
    $this->travelTo('2025-12-31 23:00:00');

    $series = Series::factory()->create();

    $this->assertEquals(CalendarSyncStatus::PENDING, $series->sync_status);
    $this->assertNull($series->synced_at);

    new ParseCalendarJob($series)->handle();

    $this->assertDatabaseCount(Round::class, 2);
    $this->assertDatabaseCount(Session::class, 4);
    $this->assertCount(2, $series->rounds);

    $firstRound = $series->rounds->first();

    $this->assertEquals('Australian Grand Prix', $firstRound->name);

    $this->assertEquals('2026-01-01', $firstRound->start_date->format('Y-m-d'));
    $this->assertEquals('2026-01-03', $firstRound->end_date->format('Y-m-d'));

    $this->assertCount(3, $firstRound->sessions);

    $sessions = $firstRound->sessions;

    $freePracticeOne = $sessions[0];

    $this->assertEquals('Free Practice 1', $freePracticeOne->name);
    $this->assertEquals('testing-F1-20260101080000@testing.io', $freePracticeOne->uid);
    $this->assertEquals('2026-01-01 08:00:00', $freePracticeOne->starts_at->format('Y-m-d H:i:s'));
    $this->assertEquals('2026-01-01 10:00:00', $freePracticeOne->ends_at->format('Y-m-d H:i:s'));
    $this->assertEquals(SessionType::PRACTICE, $freePracticeOne->type);

    $qualifying = $sessions[1];

    $this->assertEquals('Qualifying', $qualifying->name);
    $this->assertEquals('testing-F1-20260102080000@testing.io', $qualifying->uid);
    $this->assertEquals('2026-01-02 08:00:00', $qualifying->starts_at->format('Y-m-d H:i:s'));
    $this->assertEquals('2026-01-02 10:00:00', $qualifying->ends_at->format('Y-m-d H:i:s'));
    $this->assertEquals(SessionType::QUALIFYING, $qualifying->type);

    $race = $sessions[2];

    $this->assertEquals('Race', $race->name);
    $this->assertEquals('testing-F1-20260103080000@testing.io', $race->uid);
    $this->assertEquals('2026-01-03 08:00:00', $race->starts_at->format('Y-m-d H:i:s'));
    $this->assertEquals('2026-01-03 10:00:00', $race->ends_at->format('Y-m-d H:i:s'));
    $this->assertEquals(SessionType::RACE, $race->type);

    $secondRound = $series->rounds->last();

    $this->assertEquals('Chinese Grand Prix', $secondRound->name);

    $this->assertCount(1, $secondRound->sessions);

    $freePracticeOne = $secondRound->sessions->first();

    $this->assertEquals('Free Practice 1', $freePracticeOne->name);
    $this->assertEquals('testing-F1-20260108080000@testing.io', $freePracticeOne->uid);
    $this->assertEquals('2026-01-08 08:00:00', $freePracticeOne->starts_at->format('Y-m-d H:i:s'));
    $this->assertEquals('2026-01-08 10:00:00', $freePracticeOne->ends_at->format('Y-m-d H:i:s'));
    $this->assertEquals(SessionType::PRACTICE, $freePracticeOne->type);

    $series->refresh();

    $this->assertEquals(CalendarSyncStatus::SYNCED, $series->sync_status);
    $this->assertNotNull($series->synced_at);
});

test('updates existing sessions', function () {
    $this->travelTo('2025-12-31 23:00:00');

    $series = Series::factory()->create();
    $round = Round::factory()
        ->for($series)
        ->create([
            'name' => 'Australian Grand Prix',
        ]);

    $session = Session::factory()
        ->for($round)
        ->create([
            'uid' => 'testing-F1-20260101080000@testing.io',
            'name' => 'Qualifying',
            'starts_at' => '2025-12-31 12:00:00',
            'ends_at' => '2025-12-31 14:00:00',
            'type' => SessionType::QUALIFYING,
        ]);

    new ParseCalendarJob($series)->handle();

    $this->assertDatabaseCount(Round::class, 2);
    $this->assertDatabaseCount(Session::class, 4);

    $session->refresh();

    $this->assertEquals('Free Practice 1', $session->name);
    $this->assertEquals('testing-F1-20260101080000@testing.io', $session->uid);
    $this->assertEquals('2026-01-01 08:00:00', $session->starts_at->format('Y-m-d H:i:s'));
    $this->assertEquals('2026-01-01 10:00:00', $session->ends_at->format('Y-m-d H:i:s'));
    $this->assertEquals(SessionType::PRACTICE, $session->type);
});

test('does not create sessions for events with a start date in the past', function () {
    $this->travelTo('2026-01-02 18:00:00');

    $series = Series::factory()->create();

    new ParseCalendarJob($series)->handle();

    $this->assertDatabaseCount(Session::class, 2);

    foreach (Session::all() as $session) {
        $this->assertTrue($session->starts_at->isFuture());
    }
});

test('sets the correct statuses for a successful execution', function () {
    $series = Series::factory()->create();

    $statuses = [];

    Series::updated(function (Series $series) use (&$statuses) {
        if ($series->wasChanged('sync_status')) {
            $statuses[] = $series->sync_status->value;
        }
    });

    new ParseCalendarJob($series)->handle();

    $this->assertEquals([
        CalendarSyncStatus::SYNCING->value,
        CalendarSyncStatus::SYNCED->value,
    ], $statuses);
});

test('marks the sync as failed when an exception is thrown', function () {
    // beforeEach at the top of the test already instantiates a mocked object, so Http::fake won't work. Swapping in the Factory and calling Http::fake again fixes it
    Http::swap(new Factory);
    Http::fake([
        '*' => Http::failedConnection('Connection failed'),
    ]);

    Sentry::shouldReceive('captureException')
        ->once()
        ->with(Mockery::type(ConnectionException::class));

    $series = Series::factory()->create();

    $this->assertNull($series->sync_error);

    new ParseCalendarJob($series)->handle();

    $series->refresh();

    $this->assertEquals('Connection failed', $series->sync_error);
    $this->assertEquals(CalendarSyncStatus::FAILED, $series->sync_status);
});
