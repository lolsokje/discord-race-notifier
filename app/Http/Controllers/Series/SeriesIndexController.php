<?php

declare(strict_types=1);

namespace App\Http\Controllers\Series;

use App\Http\Resources\SeriesResource;
use App\Models\Series;
use Inertia\Inertia;
use Inertia\Response;

final readonly class SeriesIndexController
{
    public function __invoke(): Response
    {
        $series = Series::query()
            ->orderBy('full_name')
            ->paginate(10);

        return Inertia::render('Series/Index', [
            'series' => SeriesResource::collection($series),
        ]);
    }
}
