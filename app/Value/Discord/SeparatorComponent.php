<?php

declare(strict_types=1);

namespace App\Value\Discord;

use App\Contracts\DiscordComponentInterface;
use App\Enums\DiscordComponentType;
use App\Enums\DiscordSeparatorSpacing;

final readonly class SeparatorComponent implements DiscordComponentInterface
{
    public function __construct(
        private bool $divider = true,
        private DiscordSeparatorSpacing $spacing = DiscordSeparatorSpacing::LARGE,
    ) {}

    public function toArray(): array
    {
        return [
            'type' => DiscordComponentType::SEPARATOR->value,
            'divider' => $this->divider,
            'spacing' => $this->spacing->value,
        ];
    }
}
