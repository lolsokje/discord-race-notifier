<?php

declare(strict_types=1);

use App\Http\Controllers\Series\SeriesIndexController;
use App\Models\Series;
use Inertia\Testing\AssertableInertia;

mutates(SeriesIndexController::class);

test('renders the page for admins', function () {
    Series::factory(15)->create();

    $this->asAdmin()
        ->get(route('series.index'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Series/Index')
            ->has('series.data', 10));
});

test('does not render the page for guests', function () {
    $this->get(route('series.index'))
        ->assertRedirectToLogin();
});
