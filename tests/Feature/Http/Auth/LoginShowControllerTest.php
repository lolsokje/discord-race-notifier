<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\LoginShowController;
use Inertia\Testing\AssertableInertia;

mutates(LoginShowController::class);

test('renders the page for guests', function () {
    $this->get(route('auth.show'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Auth/Show'));
});

test('does not render the page for authenticated users', function () {
    $this->asAdmin()
        ->get(route('auth.show'))
        ->assertRedirectToRoute('index');
});
