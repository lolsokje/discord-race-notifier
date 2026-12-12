<?php

declare(strict_types=1);

use App\Enums\CalendarSyncStatus;
use App\Http\Controllers\Sync\RetryCalendarSyncController;
use App\Jobs\ParseCalendarJob;
use App\Models\Series;
use Illuminate\Support\Facades\Queue;

mutates(RetryCalendarSyncController::class);

test('admins can retry failed syncs', function () {
    Queue::fake();

    $series = Series::factory()
        ->failed()
        ->create();

    $this->asAdmin()
        ->fromRoute('series.edit', $series)
        ->post(route('series.sync.retry', $series))
        ->assertRedirectToRoute('series.edit', $series)
        ->assertInertiaFlash('success');

    $series->refresh();

    $this->assertEquals(CalendarSyncStatus::SYNCING, $series->sync_status);
    $this->assertNull($series->sync_error);

    Queue::assertPushed(ParseCalendarJob::class);
});

test('only failed jobs can be retried', function (
    CalendarSyncStatus $status,
) {
    Queue::fake();

    $series = Series::factory()->create([
        'sync_status' => $status,
    ]);

    $this->asAdmin()
        ->fromRoute('series.edit', $series)
        ->post(route('series.sync.retry', $series))
        ->assertRedirectToRoute('series.edit', $series)
        ->assertInertiaFlash('error');

    Queue::assertNothingPushed();
})->with([
    ['status' => CalendarSyncStatus::PENDING],
    ['status' => CalendarSyncStatus::SYNCING],
    ['status' => CalendarSyncStatus::SYNCED],
]);

test('guests can not retry syncs', function () {
    Queue::fake();

    $series = Series::factory()
        ->failed()
        ->create();

    $this->post(route('series.sync.retry', $series))
        ->assertRedirectToLogin()
        ->assertInertiaFlashMissing('success');

    Queue::assertNothingPushed();
});
