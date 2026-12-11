<?php

declare(strict_types=1);

namespace App\Http\Controllers\Series;

use App\Contracts\NormalisesRequest;
use App\Http\Requests\SeriesRequest;
use App\Jobs\ParseCalendarJob;
use App\Models\Series;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

final readonly class SeriesUpdateController
{
    public function __construct(
        private NormalisesRequest $requestNormaliser,
    ) {}

    public function __invoke(
        Series $series,
        SeriesRequest $request,
    ): RedirectResponse {
        $series->update($this->requestNormaliser->normaliseRequest($request->validated()));

        if ($series->wasChanged('calendar_url')) {
            ParseCalendarJob::dispatch($series);
        }

        Inertia::flash('success', 'Series has been updated');

        return to_route('series.edit', $series);
    }
}
