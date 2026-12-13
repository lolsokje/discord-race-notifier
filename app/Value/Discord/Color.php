<?php

declare(strict_types=1);

namespace App\Value\Discord;

use InvalidArgumentException;

final readonly class Color
{
    private function __construct(
        public int $value,
    ) {}

    public static function new(string $color): self
    {
        // Standard hex color code (0-9, A-F, 6 digits) with optional #
        $pattern = '/^#?[A-Fa-f0-9]{6}$/';

        if (! preg_match($pattern, $color)) {
            throw new InvalidArgumentException("Color [$color] does not match the required pattern");
        }

        /** @var int $decimal */
        $decimal = hexdec($color);

        return new self($decimal);
    }
}
