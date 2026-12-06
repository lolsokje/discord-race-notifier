<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

final readonly class LogoutController
{
    public function __invoke(
        Request $request,
    ): RedirectResponse {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        Inertia::flash('success', "You've been logged out");

        $request->session()->regenerateToken();

        return to_route('index');
    }
}
