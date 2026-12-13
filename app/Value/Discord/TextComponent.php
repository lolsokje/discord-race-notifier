<?php

declare(strict_types=1);

namespace App\Value\Discord;

use App\Contracts\DiscordComponentInterface;
use App\Enums\DiscordComponentType;

final readonly class TextComponent implements DiscordComponentInterface
{
    public function __construct(
        private string $content,
    ) {}

    public function toArray(): array
    {
        return [
            'type' => DiscordComponentType::TEXT->value,
            'content' => $this->content,
        ];
    }
}
