<?php

declare(strict_types=1);

namespace App\Http\Controllers\Series;

use App\Http\Resources\SeriesResource;
use App\Models\Series;
use Inertia\Inertia;
use Inertia\Response;

final readonly class SeriesEditController
{
    public function __invoke(
        Series $series,
    ): Response {
        return Inertia::render('Series/Edit', [
            'series' => SeriesResource::make($series),
        ]);
    }
}
