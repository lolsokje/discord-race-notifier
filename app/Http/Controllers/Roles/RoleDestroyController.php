<?php

declare(strict_types=1);

namespace App\Http\Controllers\Roles;

use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

final readonly class RoleDestroyController
{
    public function __invoke(
        Role $role,
    ): RedirectResponse {
        $role->delete();

        Inertia::flash('success', 'Role has been deleted');

        return to_route('roles.index');
    }
}
