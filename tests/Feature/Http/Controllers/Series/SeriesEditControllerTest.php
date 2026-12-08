<?php

declare(strict_types=1);

use App\Http\Controllers\Series\SeriesEditController;
use App\Models\Series;
use Inertia\Testing\AssertableInertia;

mutates(SeriesEditController::class);

test('renders the page for admins', function () {
    $series = Series::factory()->create();

    $this->asAdmin()
        ->get(route('series.edit', $series))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Series/Edit')
            ->has('series', fn (AssertableInertia $prop) => $prop
                ->where('id', $series->id)
                ->etc()
            )
        );
});

test('does not render the page for guests', function () {
    $series = Series::factory()->create();

    $this->get(route('series.edit', $series))
        ->assertRedirectToLogin();
});
