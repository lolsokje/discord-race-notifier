<?php

declare(strict_types=1);

namespace App\Http\Controllers\Series;

use App\Http\Requests\SeriesRequest;
use App\Models\Series;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

final readonly class SeriesStoreController
{
    public function __invoke(
        SeriesRequest $request,
    ): RedirectResponse {
        Series::create($request->validated());

        Inertia::flash('success', 'Series has been created');

        return to_route('series.index');
    }
}
