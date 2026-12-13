<?php

declare(strict_types=1);

use App\Http\Controllers\Webhooks\WebhookStoreController;
use App\Http\Requests\WebhookRequest;
use App\Models\Webhook;
use Tests\Support\RequestFactories\Factories\WebhookRequestFactory;

mutates([
    WebhookStoreController::class,
    WebhookRequest::class,
]);

test('admins can store new webhooks', function () {
    $response = $this->asAdmin()
        ->post(route('webhooks.store'), [
            'name' => 'F1',
            'webhook_url' => 'https://discord.com/api/webhooks/abc',
        ])
        ->assertInertiaFlash('success');

    $this->assertDatabaseCount(Webhook::class, 1);

    $this->assertDatabaseHas(Webhook::class, [
        'name' => 'F1',
        'webhook_url' => 'https://discord.com/api/webhooks/abc',
    ]);

    $webhook = Webhook::first();

    $response->assertRedirectToRoute('webhooks.edit', $webhook);
});

test('the request must be valid', function () {
    $this->asAdmin()
        ->post(route('webhooks.store'))
        ->assertInvalid(['name', 'webhook_url'])
        ->assertInertiaFlashMissing('success');

    $this->assertDatabaseEmpty(Webhook::class);
});

test('validates the request', function (
    WebhookRequestFactory $factory,
) {
    $payload = $factory->create();

    $this->asAdmin()
        ->from(route('webhooks.create'))
        ->post(route('webhooks.store'), $payload)
        ->assertRedirectToRoute('webhooks.create')
        ->assertInvalid($factory->invalidKeys());
})->with(WebhookRequestFactory::new()->validationTestCases());

test('guests can not store webhooks', function () {
    $this->post(route('webhooks.store'), [
        'name' => 'F1',
        'webhook_url' => 'https://discord.com/api/webhooks/abc',
    ])
        ->assertRedirectToLogin();

    $this->assertDatabaseEmpty(Webhook::class);
});
