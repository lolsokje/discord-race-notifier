<?php

declare(strict_types=1);

namespace App\Http\RequestNormalisers;

use App\Contracts\NormalisesRequest;

final readonly class SeriesRequestNormaliser implements NormalisesRequest
{
    /**
     * @return array<string, mixed>
     */
    public function normaliseRequest(
        array $request,
    ): array {
        /** @var string $calendarUrl */
        $calendarUrl = $request['calendar_url'];
        $calendarUrl = str_replace('webcal://', 'https://', $calendarUrl);

        /** @var array<string, mixed> $attributes */
        $attributes = array_merge(
            $request,
            ['calendar_url' => $calendarUrl],
        );

        return $attributes;
    }
}
