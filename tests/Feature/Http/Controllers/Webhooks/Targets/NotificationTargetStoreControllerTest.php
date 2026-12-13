<?php

declare(strict_types=1);

use App\Http\Controllers\Webhooks\NotificationTargets\NotificationTargetStoreController;
use App\Http\Requests\NotificationTargetRequest;
use App\Models\NotificationTarget;
use App\Models\Role;
use App\Models\Series;
use App\Models\Webhook;

mutates([
    NotificationTargetStoreController::class,
    NotificationTargetRequest::class,
]);

test('admins can store new targets', function () {
    $webhook = Webhook::factory()->create();
    $series = Series::factory()->create();
    $role = Role::factory()->create();

    $this->asAdmin()
        ->post(route('webhooks.targets.store', $webhook), [
            'series_id' => $series->id,
            'role_id' => $role->id,
        ])
        ->assertRedirectToRoute('webhooks.edit', $webhook)
        ->assertInertiaFlash('success');

    $this->assertCount(1, $webhook->notificationTargets);

    $target = $webhook->notificationTargets->first();

    $this->assertTrue($target->series->is($series));
    $this->assertTrue($target->role->is($role));
});

test('admins can update existing targets', function () {
    $webhook = Webhook::factory()
        ->has(NotificationTarget::factory())
        ->create();

    $target = $webhook->notificationTargets->first();

    $series = $target->series;
    $role = Role::factory()->create();

    $this->assertFalse($target->role->is($role));

    $this->asAdmin()
        ->post(route('webhooks.targets.store', $webhook), [
            'series_id' => $target->series_id,
            'role_id' => $role->id,
        ]);

    $this->assertCount(1, $webhook->notificationTargets);

    $target->refresh();

    $this->assertTrue($target->series->is($series));
    $this->assertTrue($target->role->is($role));
});

test('the request must be valid', function () {
    $webhook = Webhook::factory()->create();

    $this->asAdmin()
        ->fromRoute('webhooks.edit', $webhook)
        ->post(route('webhooks.targets.store', $webhook))
        ->assertRedirectToRoute('webhooks.edit', $webhook)
        ->assertInvalid(['series_id', 'role_id'])
        ->assertInertiaFlashMissing('success');

    $this->assertCount(0, $webhook->notificationTargets);
});

test('the series and role must exist', function () {
    $webhook = Webhook::factory()->create();

    $this->asAdmin()
        ->fromRoute('webhooks.edit', $webhook)
        ->post(route('webhooks.targets.store', $webhook), [
            'series_id' => 1000,
            'role_id' => 1000,
        ])
        ->assertRedirectToRoute('webhooks.edit', $webhook)
        ->assertInvalid(['series_id', 'role_id'])
        ->assertInertiaFlashMissing('success');

    $this->assertCount(0, $webhook->notificationTargets);
});

test('guests can not store new targets', function () {
    $webhook = Webhook::factory()->create();
    $series = Series::factory()->create();
    $role = Role::factory()->create();

    $this->post(route('webhooks.targets.store', $webhook), [
        'series_id' => $series->id,
        'role_id' => $role->id,
    ])
        ->assertRedirectToLogin()
        ->assertInertiaFlashMissing('success');

    $this->assertCount(0, $webhook->notificationTargets);
});
