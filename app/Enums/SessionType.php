<?php

declare(strict_types=1);

namespace App\Enums;

use Sentry\Severity;

use function Sentry\captureMessage;

enum SessionType: string
{
    case PRACTICE = 'practice';
    case QUALIFYING = 'qualifying';
    case RACE = 'race';

    public static function fromSession(string $session): self
    {
        $session = strtolower($session);

        if (str_contains($session, 'qualifying')) {
            return self::QUALIFYING;
        }

        if (str_contains($session, 'practice')) {
            return self::PRACTICE;
        }

        if (str_contains($session, 'race')) {
            return self::RACE;
        }

        captureMessage("Session [$session] did not match any session type", level: Severity::warning());

        return self::RACE;
    }
}
