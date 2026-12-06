<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\Discord\DiscordRedirectController;

mutates(DiscordRedirectController::class);

test('redirects the user', function () {
    $this->get(route('auth.discord.redirect'))
        ->assertRedirect();
});
