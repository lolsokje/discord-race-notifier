<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use Inertia\Inertia;
use Inertia\Response;

final readonly class LoginShowController
{
    public function __invoke(): Response
    {
        return Inertia::render('Auth/Show');
    }
}
