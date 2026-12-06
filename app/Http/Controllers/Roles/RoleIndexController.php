<?php

declare(strict_types=1);

namespace App\Http\Controllers\Roles;

use App\Http\Resources\RoleResource;
use App\Models\Role;
use Inertia\Inertia;
use Inertia\Response;

final readonly class RoleIndexController
{
    public function __invoke(): Response
    {
        $roles = Role::query()
            ->orderBy('name')
            ->paginate(10);

        return Inertia::render('Roles/Index', [
            'roles' => RoleResource::collection($roles),
        ]);
    }
}
