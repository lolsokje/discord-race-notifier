<?php

declare(strict_types=1);

use App\Http\Controllers\Roles\RoleDestroyController;
use App\Models\Role;

mutates(RoleDestroyController::class);

test('admins can delete roles', function () {
    $role = Role::factory()->create();

    $this->asAdmin()
        ->delete(route('roles.destroy', $role))
        ->assertRedirectToRoute('roles.index')
        ->assertInertiaFlash('success');

    $this->assertModelMissing($role);
});

test('guests can not delete roles', function () {
    $role = Role::factory()->create();

    $this->delete(route('roles.destroy', $role))
        ->assertRedirectToLogin();

    $this->assertModelExists($role);
});
