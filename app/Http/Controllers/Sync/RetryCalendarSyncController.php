<?php

declare(strict_types=1);

namespace App\Http\Controllers\Sync;

use App\Enums\CalendarSyncStatus;
use App\Jobs\ParseCalendarJob;
use App\Models\Series;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final readonly class RetryCalendarSyncController
{
    public function __invoke(
        Series $series,
        // ): JsonResponse {
    ): Response {
        if ($series->sync_status !== CalendarSyncStatus::FAILED) {
            Inertia::flash('error', 'This sync can not be retried');

            return back();
        }

        $series->update([
            'sync_status' => CalendarSyncStatus::SYNCING->value,
            'sync_error' => null,
        ]);

        ParseCalendarJob::dispatch($series);

        Inertia::flash('success', 'The sync has been queued to be retried');

        return back();
    }
}
