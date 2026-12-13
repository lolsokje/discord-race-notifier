<?php

declare(strict_types=1);

namespace App\Value\Discord;

use App\Contracts\DiscordComponentInterface;

final class DiscordEmbed
{
    /** @var list<DiscordComponentInterface> */
    private array $components;

    private function __construct() {}

    public static function new(): self
    {
        return new self;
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
            'flags' => 32768,
            'username' => 'RAWE CEEK',
            'allowed_mentions' => [
                'parse' => [
                    'roles',
                ],
                'roles' => [],
                'users' => [],
                'replied_user' => false,
            ],
            'components' => $components,
        ];
    }
}
