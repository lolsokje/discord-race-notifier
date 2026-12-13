<?php

declare(strict_types=1);

use App\Jobs\SendSessionNotificationJob;
use App\Models\NotificationTarget;
use App\Models\Round;
use App\Models\Series;
use App\Models\Session;
use App\Models\Webhook;
use GuzzleHttp\Psr7\Response as GuzzleResponse;
use Illuminate\Http\Client\Response as IlluminateResponse;
use Illuminate\Log\LogManager;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

mutates(SendSessionNotificationJob::class);

test('sends webhook requests', function () {
    $series = Series::factory()->create();

    $round = Round::factory()
        ->for($series)
        ->create();

    $session = Session::factory()
        ->for($round)
        ->create();

    $this->assertNull($session->notification_sent_at);

    $target = NotificationTarget::factory()
        ->for($series)
        ->create();

    $response = new IlluminateResponse(response: new GuzzleResponse);

    Http::shouldReceive('post')
        ->once()
        ->withSomeOfArgs($target->webhook->webhook_url.'?with_components=true')
        ->andReturn($response);

    new SendSessionNotificationJob(
        series: $series,
        session: $session,
        target: $target,
    )->handle(app()->get(LogManager::class));

    $this->assertNotNull($session->notification_sent_at);
});

test('does not send duplicate notifications', function () {
    Http::shouldReceive('post')->never();

    $session = Session::factory()->create(['notification_sent_at' => now()]);

    $target = NotificationTarget::factory()
        ->for($session->round->series)
        ->create();

    new SendSessionNotificationJob(
        series: $session->round->series,
        session: $session,
        target: $target,
    )->handle(app()->get(LogManager::class));
});

test('releases the job for a minute when the request fails', function () {
    $series = Series::factory()->create();
    $round = Round::factory()
        ->for($series)
        ->create();

    $session = Session::factory()
        ->for($round)
        ->create();

    $this->assertNull($session->notification_sent_at);

    $webhook = Webhook::factory()->create();

    $target = NotificationTarget::factory()
        ->for($series)
        ->for($webhook)
        ->create();

    Http::shouldReceive('post')
        ->once()
        ->andReturn(new IlluminateResponse(response: new GuzzleResponse(status: SymfonyResponse::HTTP_INTERNAL_SERVER_ERROR)));

    $job = new SendSessionNotificationJob(
        series: $series,
        session: $session,
        target: $target,
    )->withFakeQueueInteractions();

    $job->handle(app()->get(LogManager::class));

    $job->assertReleased(delay: 60);

    $session->refresh();

    $this->assertNull($session->notification_sent_at);
});

test('handles completely failed jobs', function () {
    Http::shouldReceive('post')
        ->once()
        ->andReturn(new IlluminateResponse(response: new GuzzleResponse(status: SymfonyResponse::HTTP_INTERNAL_SERVER_ERROR)));

    Sentry::shouldReceive('captureException')->once();

    $series = Series::factory()->create();
    $session = Session::factory()->create();
    $target = NotificationTarget::factory()->create();

    $job = new SendSessionNotificationJob(
        series: $series,
        session: $session,
        target: $target,
    )->withFakeQueueInteractions();

    $job->handle(app()->get(LogManager::class));

    $job->failed(new Exception);
});
