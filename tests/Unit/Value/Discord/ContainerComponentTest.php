<?php

declare(strict_types=1);

use App\Enums\DiscordComponentType;
use App\Enums\DiscordSeparatorSpacing;
use App\Value\Discord\ContainerComponent;
use App\Value\Discord\SeparatorComponent;
use App\Value\Discord\TextComponent;

mutates(ContainerComponent::class);

test('returns the component as an array', function () {
    $component = ContainerComponent::new('#0000FF')
        ->addComponent(new TextComponent('before separator'))
        ->addComponent(new SeparatorComponent)
        ->addComponent(new TextComponent('after separator'));

    $this->assertEquals([
        'type' => DiscordComponentType::CONTAINER->value,
        'accent_color' => 255,
        'components' => [
            [
                'type' => DiscordComponentType::TEXT->value,
                'content' => 'before separator',
            ],
            [
                'type' => DiscordComponentType::SEPARATOR->value,
                'divider' => true,
                'spacing' => DiscordSeparatorSpacing::LARGE->value,
            ],
            [
                'type' => DiscordComponentType::TEXT->value,
                'content' => 'after separator',
            ],
        ],
    ], $component->toArray());
});
