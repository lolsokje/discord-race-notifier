<?php

declare(strict_types=1);

use App\Http\Controllers\Webhooks\WebhookCreateController;
use Inertia\Testing\AssertableInertia;

mutates(WebhookCreateController::class);

test('renders the page for admins', function () {
    $this->asAdmin()
        ->get(route('webhooks.create'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Webhooks/Create'));
});

test('does not render the page for guests', function () {
    $this->get(route('webhooks.create'))
        ->assertRedirectToLogin();
});
