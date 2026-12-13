<?php

declare(strict_types=1);

use App\Http\Controllers\Webhooks\WebhookEditController;
use App\Models\NotificationTarget;
use App\Models\Webhook;
use Inertia\Testing\AssertableInertia;

mutates(WebhookEditController::class);

test('renders the page for admins', function () {
    $webhook = Webhook::factory()
        ->has(NotificationTarget::factory())
        ->create();

    $this->asAdmin()
        ->get(route('webhooks.edit', $webhook))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Webhooks/Edit')
            ->has('webhook', fn (AssertableInertia $prop) => $prop
                ->where('id', $webhook->id)
                ->etc()
            )
            ->has('notification_targets', 1)
            ->has('series')
            ->has('roles')
        );
});

test('does not render the page for guests', function () {
    $webhook = Webhook::factory()->create();

    $this->get(route('webhooks.edit', $webhook))
        ->assertRedirectToLogin();
});
