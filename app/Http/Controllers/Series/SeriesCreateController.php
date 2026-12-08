<?php

declare(strict_types=1);

namespace App\Http\Controllers\Series;

use Inertia\Inertia;
use Inertia\Response;

final readonly class SeriesCreateController
{
    public function __invoke(): Response
    {
        return Inertia::render('Series/Create');
    }
}
