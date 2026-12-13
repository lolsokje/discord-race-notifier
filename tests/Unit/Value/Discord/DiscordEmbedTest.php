<?php

declare(strict_types=1);

use App\Enums\DiscordComponentType;
use App\Value\Discord\DiscordEmbed;
use App\Value\Discord\TextComponent;

mutates(DiscordEmbed::class);

test('returns the embed as an array', function () {
    $component = DiscordEmbed::new()
        ->addComponent(new TextComponent('test'));

    $this->assertEquals([
        'flags' => 32768,
        'username' => 'RAWE CEEK',
        'allowed_mentions' => [
            'parse' => ['roles'],
            'roles' => [],
            'users' => [],
            'replied_user' => false,
        ],
        'components' => [
            [
                'type' => DiscordComponentType::TEXT->value,
                'content' => 'test',
            ],
        ],
    ], $component->toArray());
});
