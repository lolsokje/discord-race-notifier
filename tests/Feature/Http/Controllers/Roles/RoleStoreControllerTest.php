<?php

declare(strict_types=1);

use App\Http\Controllers\Roles\RoleStoreController;
use App\Http\Requests\RoleRequest;
use App\Models\Role;
use Tests\Support\RequestFactories\Factories\RoleRequestFactory;

mutates(RoleRequest::class);
mutates(RoleStoreController::class);

test('admins can store new roles', function () {
    $payload = RoleRequestFactory::new()->create();

    $this->asAdmin()
        ->post(route('roles.store'), $payload)
        ->assertRedirectToRoute('roles.index')
        ->assertInertiaFlash('success');

    $this->assertDatabaseCount(Role::class, 1);

    $this->assertDatabaseHas(Role::class, $payload);
});

test('the request must be valid', function () {
    $this->asAdmin()
        ->post(route('roles.store'))
        ->assertInvalid(['discord_id', 'name']);

    $this->assertDatabaseCount(Role::class, 0);
});

test('the role must be unique', function () {
    $role = Role::factory()->create();

    $this->asAdmin()
        ->post(route('roles.store'), [
            'discord_id' => $role->discord_id,
            'name' => $role->name,
        ])
        ->assertInvalid(['discord_id', 'name']);

    $this->assertDatabaseCount(Role::class, 1);
});

test('guests can not store new roles', function () {
    $this->post(route('roles.store'), RoleRequestFactory::new()->create())
        ->assertRedirectToLogin();

    $this->assertDatabaseCount(Role::class, 0);
});
