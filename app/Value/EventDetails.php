<?php

declare(strict_types=1);

namespace App\Value;

use App\Enums\SessionType;

final readonly class EventDetails
{
    private function __construct(
        public string $series,
        public string $event,
        public string $session,
        public SessionType $sessionType,
    ) {}

    public static function fromEventSummary(string $summary): self
    {
        /** @var string $trimmed */
        $trimmed = preg_replace('/ +/', ' ', $summary);
        [$series, $event, $session] = explode(' — ', $trimmed);

        return new self(
            series: $series,
            event: $event,
            session: $session,
            sessionType: SessionType::fromSession($session),
        );
    }
}
