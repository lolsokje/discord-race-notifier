<?php

declare(strict_types=1);

namespace App\Http\Controllers\Series;

use App\Http\Requests\SeriesRequest;
use App\Models\Series;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

final readonly class SeriesUpdateController
{
    public function __invoke(
        Series $series,
        SeriesRequest $request,
    ): RedirectResponse {
        $series->update($request->validated());

        Inertia::flash('success', 'Series has been updated');

        return to_route('series.edit', $series);
    }
}
