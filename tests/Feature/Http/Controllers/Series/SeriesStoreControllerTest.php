<?php

declare(strict_types=1);

use App\Contracts\NormalisesRequest;
use App\Http\Controllers\Series\SeriesStoreController;
use App\Http\Requests\SeriesRequest;
use App\Jobs\ParseCalendarJob;
use App\Models\Series;
use Illuminate\Support\Facades\Queue;
use Tests\Support\RequestFactories\Factories\SeriesRequestFactory;

mutates(SeriesRequest::class);
mutates(SeriesStoreController::class);

test('admins can store new series', function () {
    Queue::fake();

    $payload = SeriesRequestFactory::new()->create();

    $this->asAdmin()
        ->post(route('series.store'), $payload)
        ->assertRedirectToRoute('series.index')
        ->assertInertiaFlash('success');

    $this->assertDatabaseCount(Series::class, 1);
    $this->assertDatabaseHas(Series::class, $payload);

    Queue::assertPushed(ParseCalendarJob::class);
});

test('normalises the request', function () {
    Queue::fake();

    $payload = SeriesRequestFactory::new()->create();

    $normaliser = $this->mock(NormalisesRequest::class);
    $normaliser->shouldReceive('normaliseRequest')
        ->once()
        ->andReturn($payload);

    $this->asAdmin()
        ->post(route('series.store'), $payload)
        ->assertRedirectToRoute('series.index');
});

test('the request must be valid', function () {
    Queue::fake();

    $this->asAdmin()
        ->from(route('series.create'))
        ->post(route('series.store'))
        ->assertRedirectToRoute('series.create')
        ->assertInvalid(['short_name', 'full_name', 'colour', 'notification_minutes', 'calendar_url']);

    $this->assertDatabaseEmpty(Series::class);

    Queue::assertNothingPushed();
});

test('validates the request', function (
    SeriesRequestFactory $factory,
) {
    Queue::fake();

    $payload = $factory->create();

    $this->asAdmin()
        ->from(route('series.create'))
        ->post(route('series.store'), $payload)
        ->assertRedirectToRoute('series.create')
        ->assertInvalid($factory->invalidKeys());

    Queue::assertNothingPushed();
})->with(SeriesRequestFactory::new()->validationTestCases());

test('guests can not store new series', function () {
    Queue::fake();

    $this->post(route('series.store'), [
        'short_name' => 'F1',
        'full_name' => 'Formula 1',
        'colour' => '#FF0000',
        'notification_minutes' => 15,
    ])
        ->assertRedirectToLogin()
        ->assertInertiaFlashMissing('success');

    $this->assertDatabaseEmpty(Series::class);

    Queue::assertNothingPushed();
});
