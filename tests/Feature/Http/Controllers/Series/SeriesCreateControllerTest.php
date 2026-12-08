<?php

declare(strict_types=1);

use App\Http\Controllers\Series\SeriesCreateController;
use Inertia\Testing\AssertableInertia;

mutates(SeriesCreateController::class);

test('renders the page for admins', function () {
    $this->asAdmin()
        ->get(route('series.create'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Series/Create'));
});

test('does not render the page for guests', function () {
    $this->get(route('series.create'))
        ->assertRedirectToLogin();
});
