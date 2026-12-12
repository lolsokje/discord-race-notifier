<?php

declare(strict_types=1);

use App\Contracts\NormalisesRequest;
use App\Http\Controllers\Series\SeriesUpdateController;
use App\Http\Requests\SeriesRequest;
use App\Jobs\ParseCalendarJob;
use App\Models\Series;
use Tests\Support\RequestFactories\Factories\SeriesRequestFactory;

mutates([
    SeriesRequest::class,
    SeriesUpdateController::class,
]);

test('admins can update series', function () {
    Queue::fake();

    $series = Series::factory()->create();

    $payload = SeriesRequestFactory::new()->create();

    $this->asAdmin()
        ->patch(route('series.update', $series), $payload)
        ->assertRedirectToRoute('series.edit', $series)
        ->assertInertiaFlash('success');

    $series->refresh();

    foreach ($payload as $key => $value) {
        $this->assertEquals($value, $series->getAttribute($key));
    }

    Queue::assertPushed(ParseCalendarJob::class);
});

test('normalises the request', function () {
    Queue::fake();

    $series = Series::factory()->create();

    $payload = SeriesRequestFactory::new()->create([
        'calendar_url' => 'webcal://calendar.com/f1.ics',
    ]);

    $normaliser = $this->mock(NormalisesRequest::class);
    $normaliser->shouldReceive('normaliseRequest')
        ->once()
        ->andReturn($payload);

    $this->asAdmin()
        ->patch(route('series.update', $series), $payload)
        ->assertRedirectToRoute('series.edit', $series);
});

test('does not dispatch the job if the calendar url has not changed', function () {
    Queue::fake();

    $series = Series::factory()->create();

    $payload = SeriesRequestFactory::new()->create([
        'calendar_url' => $series->calendar_url,
    ]);

    $this->asAdmin()
        ->patch(route('series.update', $series), $payload)
        ->assertRedirectToRoute('series.edit', $series);

    Queue::assertNothingPushed();
});

test('guests can not update series', function () {
    Queue::fake();

    $series = Series::factory()->create();
    $attributes = $series->attributesToArray();

    $this->patch(route('series.update', $series), SeriesRequestFactory::new()->create())
        ->assertRedirectToLogin()
        ->assertInertiaFlashMissing('success');

    $series->refresh();

    $this->assertEquals($attributes['short_name'], $series->short_name);
    $this->assertEquals($attributes['full_name'], $series->full_name);

    Queue::assertNothingPushed();
});
