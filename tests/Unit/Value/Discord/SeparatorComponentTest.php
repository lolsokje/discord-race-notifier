<?php

declare(strict_types=1);

use App\Enums\DiscordComponentType;
use App\Enums\DiscordSeparatorSpacing;
use App\Value\Discord\SeparatorComponent;

mutates(SeparatorComponent::class);

test('returns the component as an array', function () {
    $component = new SeparatorComponent(
        divider: false,
        spacing: DiscordSeparatorSpacing::SMALL,
    );

    $this->assertEquals([
        'type' => DiscordComponentType::SEPARATOR->value,
        'divider' => false,
        'spacing' => DiscordSeparatorSpacing::SMALL->value,
    ], $component->toArray());
});
