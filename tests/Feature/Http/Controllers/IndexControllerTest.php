<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;

test('renders the page', function () {
    $this->get(route('index'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Index'));
});
