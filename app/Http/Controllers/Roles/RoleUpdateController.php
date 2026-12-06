<?php

declare(strict_types=1);

namespace App\Http\Controllers\Roles;

use App\Http\Requests\RoleRequest;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

final readonly class RoleUpdateController
{
    public function __invoke(
        Role $role,
        RoleRequest $request,
    ): RedirectResponse {
        $role->update($request->validated());

        Inertia::flash('success', 'Role has been updated');

        return to_route('roles.index');
    }
}
