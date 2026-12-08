<?php

declare(strict_types=1);

use App\Http\Controllers\Roles\RoleUpdateController;
use App\Http\Requests\RoleRequest;
use App\Models\Role;
use Tests\Support\RequestFactories\Factories\RoleRequestFactory;

mutates(RoleRequest::class);
mutates(RoleUpdateController::class);

test('admins can update roles', function () {
    $role = Role::factory()->create();

    $payload = RoleRequestFactory::new()->create([
        'discord_id' => $role->discord_id,
    ]);

    $this->asAdmin()
        ->patch(route('roles.update', $role), $payload)
        ->assertRedirectToRoute('roles.index')
        ->assertInertiaFlash('success');

    $this->assertDatabaseCount(Role::class, 1);

    $this->assertEquals($payload['name'], $role->refresh()->name);
});

test('the request must be valid', function () {
    $role = Role::factory()->create();

    $this->asAdmin()
        ->patch(route('roles.update', $role))
        ->assertInvalid(['discord_id', 'name'])
        ->assertInertiaFlashMissing('success');
});

test('the role must be unique', function () {
    $role = Role::factory()->create();
    $patchRole = Role::factory()->create();

    $this->asAdmin()
        ->patch(route('roles.update', $patchRole), [
            'discord_id' => $role->discord_id,
            'name' => $role->name,
        ])
        ->assertInvalid(['discord_id', 'name'])
        ->assertInertiaFlashMissing('success');
});

test('ignores the current model when updating', function () {
    $role = Role::factory()->create();

    $this->asAdmin()
        ->patch(route('roles.update', $role), [
            'discord_id' => $role->discord_id,
            'name' => $role->name,
        ])
        ->assertValid()
        ->assertInertiaFlash('success');
});

test('guests can not update roles', function () {
    $role = Role::factory()->create();

    $id = $role->discord_id;
    $name = $role->name;

    $this->patch(route('roles.update', $role), RoleRequestFactory::new()->create())
        ->assertRedirectToLogin();

    $this->assertEquals($id, $role->refresh()->discord_id);
    $this->assertEquals($name, $role->name);
});
