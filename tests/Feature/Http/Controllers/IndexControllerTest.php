<?php

declare(strict_types=1);

use App\Http\Controllers\IndexController;
use Inertia\Testing\AssertableInertia;

mutates(IndexController::class);

test('renders the page for admins', function () {
    $this->asAdmin()
        ->get(route('index'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Index'));
});

test('does not render the page for guests', function () {
    $this->get(route('index'))
        ->assertRedirectToRoute('auth.show');
});
