<?php

declare(strict_types=1);

use App\Enums\DiscordComponentType;
use App\Value\Discord\TextComponent;

mutates(TextComponent::class);

test('returns the component as an array', function () {
    $component = new TextComponent('content');

    $this->assertEquals([
        'type' => DiscordComponentType::TEXT->value,
        'content' => 'content',
    ], $component->toArray());
});
