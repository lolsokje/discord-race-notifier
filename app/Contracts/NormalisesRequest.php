<?php

declare(strict_types=1);

namespace App\Contracts;

interface NormalisesRequest
{
    /**
     * @return array<string, mixed>
     */
    public function normaliseRequest(array $request): array;
}
