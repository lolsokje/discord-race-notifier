<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Jobs\SendSessionNotificationJob;
use App\Models\Series;
use Illuminate\Console\Command;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(
    name: 'notifications:trigger',
    description: 'Triggers notification jobs for all relevant sessions',
)]
final class TriggerNotificationsCommand extends Command
{
    public function handle(): int
    {
        $series = Series::query()->get();

        foreach ($series as $serie) {
            $notificationMinutes = $serie->notification_minutes;
            $now = now()->startOfMinute();
            $targetStart = $now->addMinutes($notificationMinutes)->startOfMinute();

            $sessions = $serie->sessions()
                ->with('round')
                ->where('starts_at', $targetStart)
                ->whereNull('notification_sent_at')
                ->get();

            if ($sessions->isEmpty()) {
                continue;
            }

            $notificationTargets = $serie->notificationTargets()
                ->with('webhook', 'role')
                ->get();

            if ($notificationTargets->isEmpty()) {
                continue;
            }

            foreach ($sessions as $session) {
                foreach ($notificationTargets as $notificationTarget) {
                    SendSessionNotificationJob::dispatch(
                        series: $serie,
                        session: $session,
                        target: $notificationTarget,
                    );
                }
            }
        }

        return self::SUCCESS;
    }
}
