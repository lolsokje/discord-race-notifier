<?php

declare(strict_types=1);

use App\Http\Controllers\Roles\RoleIndexController;
use App\Models\Role;
use Inertia\Testing\AssertableInertia;

mutates(RoleIndexController::class);

test('renders the page for admins', function () {
    Role::factory(30)->create();

    $this->asAdmin()
        ->get(route('roles.index'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Roles/Index')
            ->has('roles.data', 20));
});

test('does not render the page for guests', function () {
    $this->get(route('roles.index'))
        ->assertRedirectToLogin();
});
