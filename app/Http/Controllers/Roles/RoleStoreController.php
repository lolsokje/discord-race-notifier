<?php

declare(strict_types=1);

namespace App\Http\Controllers\Roles;

use App\Http\Requests\RoleRequest;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

final readonly class RoleStoreController
{
    public function __invoke(
        RoleRequest $request,
    ): RedirectResponse {
        Role::create($request->validated());

        Inertia::flash('success', 'Role has been created');

        return to_route('roles.index');
    }
}
