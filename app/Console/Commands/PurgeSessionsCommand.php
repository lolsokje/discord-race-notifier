<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Round;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(
    name: 'sessions:purge',
    description: 'Purges all sessions whose startsAt lies in the past',
)]
final class PurgeSessionsCommand extends Command
{
    public function handle(): int
    {
        $rounds = Round::query()
            ->with('sessions', fn (HasMany $query) => $query->orderBy('ends_at', 'desc'))
            ->get();

        foreach ($rounds as $round) {
            $sessions = $round->sessions;
            $firstSession = $round->sessions->first();

            if (! $firstSession) {
                $round->delete();

                continue;
            }

            if (! $firstSession->ends_at->isBefore(now()->startOfDay())) {
                continue;
            }

            $sessions->each->delete();

            $round->delete();
        }

        return self::SUCCESS;
    }
}
