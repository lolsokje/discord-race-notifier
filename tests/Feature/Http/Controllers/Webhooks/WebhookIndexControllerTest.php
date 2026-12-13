<?php

declare(strict_types=1);

use App\Http\Controllers\Webhooks\WebhookIndexController;
use App\Models\Webhook;
use Inertia\Testing\AssertableInertia;

mutates(WebhookIndexController::class);

test('renders the page for admins', function () {
    Webhook::factory(15)->create();

    $this->asAdmin()
        ->get(route('webhooks.index'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Webhooks/Index')
            ->has('webhooks.data', 10));
});

test('does not render the page for guests', function () {
    $this->get(route('webhooks.index'))
        ->assertRedirectToLogin();
});
