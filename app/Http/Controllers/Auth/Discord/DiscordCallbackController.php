<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth\Discord;

use App\Models\User;
use Auth;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Laravel\Socialite\Socialite;

final readonly class DiscordCallbackController
{
    public function __invoke(): RedirectResponse
    {
        $discordUser = Socialite::driver('discord')->user();

        $discordId = $discordUser->getId();

        $isAdmin = in_array($discordId, config()->array('services.discord.admin_ids'));

        if (! $isAdmin) {
            Inertia::flash('error', 'Only admins can view this application');

            return to_route('index');
        }

        $user = User::updateOrCreate([
            'discord_id' => $discordId,
        ], [
            'username' => $discordUser->getName(),
        ]);

        Auth::login($user);

        Inertia::flash('success', "You've been logged in");

        return to_route('index');
    }
}
