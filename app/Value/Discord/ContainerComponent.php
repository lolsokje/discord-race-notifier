<?php

declare(strict_types=1);

namespace App\Value\Discord;

use App\Contracts\DiscordComponentInterface;
use App\Enums\DiscordComponentType;

final class ContainerComponent implements DiscordComponentInterface
{
    /** @var list<DiscordComponentInterface> */
    private array $components;

    private function __construct(
        private readonly Color $accentColor,
    ) {}

    public static function new(
        string $accentColor,
    ): self {
        return new self(Color::new($accentColor));
    }

    public function addComponent(
        DiscordComponentInterface $component,
    ): self {
        $this->components[] = $component;

        return $this;
    }

    public function toArray(): array
    {
        $components = [];

        foreach ($this->components as $component) {
            $components[] = $component->toArray();
        }

        return [
            'type' => DiscordComponentType::CONTAINER->value,
            'accent_color' => $this->accentColor->value,
            'components' => $components,
        ];
    }
}
