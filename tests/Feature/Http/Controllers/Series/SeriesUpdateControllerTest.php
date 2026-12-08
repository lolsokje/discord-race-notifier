<?php

declare(strict_types=1);

use App\Http\Controllers\Series\SeriesUpdateController;
use App\Http\Requests\SeriesRequest;
use App\Models\Series;
use Tests\Support\RequestFactories\Factories\SeriesRequestFactory;

mutates([
    SeriesRequest::class,
    SeriesUpdateController::class,
]);

test('admins can update series', function () {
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
});

test('guests can not update series', function () {
    $series = Series::factory()->create();
    $attributes = $series->attributesToArray();

    $this->patch(route('series.update', $series), SeriesRequestFactory::new()->create())
        ->assertRedirectToLogin()
        ->assertInertiaFlashMissing('success');

    $this->assertEquals($attributes, $series->refresh()->attributesToArray());
});
