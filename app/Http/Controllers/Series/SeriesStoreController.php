<?php

declare(strict_types=1);

namespace App\Http\Controllers\Series;

use App\Contracts\NormalisesRequest;
use App\Http\Requests\SeriesRequest;
use App\Jobs\ParseCalendarJob;
use App\Models\Series;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

final readonly class SeriesStoreController
{
    public function __construct(
        private NormalisesRequest $requestNormaliser,
    ) {}

    public function __invoke(
        SeriesRequest $request,
    ): RedirectResponse {
        $series = Series::create($this->requestNormaliser->normaliseRequest($request->validated()));

        ParseCalendarJob::dispatch($series);

        Inertia::flash('success', 'Series has been created');

        return to_route('series.index');
    }
}
