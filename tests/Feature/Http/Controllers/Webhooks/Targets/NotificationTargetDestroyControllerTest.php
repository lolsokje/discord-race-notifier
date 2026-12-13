<?php

declare(strict_types=1);

use App\Http\Controllers\Webhooks\NotificationTargets\NotificationTargetDestroyController;
use App\Models\NotificationTarget;
use App\Models\Webhook;

mutates(NotificationTargetDestroyController::class);

test('admins can delete notification targets', function () {
    $target = NotificationTarget::factory()->create();

    $this->asAdmin()
        ->delete(
            route('webhooks.targets.destroy', [
                'webhook' => $target->webhook,
                'target' => $target,
            ])
        )
        ->assertOk()
        ->assertInertiaFlash('success');

    $this->assertModelMissing($target);
});

test('admins can only delete targets for the correct webhook', function () {
    $target = NotificationTarget::factory()->create();
    $webhook = Webhook::factory()->create();

    $this->asAdmin()
        ->delete(
            route('webhooks.targets.destroy', [
                'webhook' => $webhook,
                'target' => $target,
            ])
        )
        ->assertNotFound();

    $this->assertModelExists($target);
});

test('guests can not delete notification targets', function () {
    $target = NotificationTarget::factory()->create();

    $this->delete(
        route('webhooks.targets.destroy', [
            'webhook' => $target->webhook,
            'target' => $target,
        ])
    )
        ->assertRedirectToLogin()
        ->assertInertiaFlashMissing('success');

    $this->assertModelExists($target);
});
