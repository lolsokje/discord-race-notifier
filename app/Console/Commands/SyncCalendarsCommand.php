<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Jobs\ParseCalendarJob;
use App\Models\Series;
use Illuminate\Console\Command;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(
    name: 'calendars:sync',
    description: 'Syncs all calendars',
)]
final class SyncCalendarsCommand extends Command
{
    public function handle(): int
    {
        $series = Series::all();

        foreach ($series as $serie) {
            ParseCalendarJob::dispatch($serie);
        }

        return self::SUCCESS;
    }
}
