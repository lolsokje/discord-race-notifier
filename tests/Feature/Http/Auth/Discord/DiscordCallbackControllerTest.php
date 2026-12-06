<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\Discord\DiscordCallbackController;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use SocialiteProviders\Discord\Provider;
use SocialiteProviders\Manager\OAuth2\User as OAuth2User;

mutates(DiscordCallbackController::class);

test('authenticates admins', function () {
    mockSocialite();

    $this->assertDatabaseEmpty(User::class);

    $this->get(route('auth.discord.callback'))
        ->assertRedirectToRoute('index')
        ->assertInertiaFlash('success');

    $this->assertDatabaseCount(User::class, 1);

    $this->assertDatabaseHas(User::class, [
        'username' => 'testing',
        'discord_id' => '123456789',
    ]);

    $this->assertAuthenticated();
});

test('updates existing users', function () {
    User::factory()->create([
        'discord_id' => '123456789',
        'username' => 'old',
    ]);

    mockSocialite();

    $this->get(route('auth.discord.callback'))
        ->assertRedirectToRoute('index')
        ->assertInertiaFlash('success');

    $this->assertDatabaseCount(User::class, 1);

    $this->assertDatabaseHas(User::class, [
        'username' => 'testing',
        'discord_id' => '123456789',
    ]);

    $this->assertAuthenticated();
});

test('does not authenticate non-admins', function () {
    mockSocialite(
        id: '1',
    );

    $this->assertDatabaseEmpty(User::class);

    $this->get(route('auth.discord.callback'))
        ->assertRedirectToRoute('index')
        ->assertInertiaFlash('error');

    $this->assertDatabaseCount(User::class, 0);

    $this->assertGuest();
});

function mockSocialite(
    string $id = '123456789',
): void {
    config()->set('services.discord.admin_ids', ['123456789']);

    $mockUser = new OAuth2User;
    $mockUser->name = 'testing';
    $mockUser->id = $id;

    $provider = Mockery::mock(Provider::class);

    $provider->shouldReceive('user')->andReturn($mockUser);

    Socialite::shouldReceive('driver')
        ->with('discord')
        ->andReturn($provider);
}
