<?php

declare(strict_types=1);

use App\Http\Controllers\Webhooks\WebhookUpdateController;
use App\Http\Requests\WebhookRequest;
use App\Models\Webhook;

mutates([
    WebhookUpdateController::class,
    WebhookRequest::class,
]);

test('admins can update webhooks', function () {
    $webhook = Webhook::factory()->create();

    $this->asAdmin()
        ->patch(route('webhooks.update', $webhook), [
            'name' => 'new',
            'webhook_url' => 'https://discord.com/api/webhooks/abc',
        ])
        ->assertRedirectToRoute('webhooks.edit', $webhook)
        ->assertInertiaFlash('success');

    $webhook->refresh();

    $this->assertEquals('new', $webhook->name);
    $this->assertEquals('https://discord.com/api/webhooks/abc', $webhook->webhook_url);
});

test('guests can not update webhooks', function () {
    $webhook = Webhook::factory()->create();
    $attributes = $webhook->toArray();

    $this->patch(route('webhooks.update', $webhook), [
        'name' => 'new',
        'webhook_url' => 'https://discord.com/api/webhooks/abc',
    ])
        ->assertRedirectToLogin()
        ->assertInertiaFlashMissing('success');

    $webhook->refresh();

    $this->assertEquals($attributes, $webhook->toArray());
});
