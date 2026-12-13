<?php

declare(strict_types=1);

namespace App\Enums;

enum DiscordComponentType: int
{
    case TEXT = 10;
    case SEPARATOR = 14;
    case CONTAINER = 17;
}
