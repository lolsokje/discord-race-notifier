<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Jobs\SendSessionNotificationJob;
use App\Models\Series;
use Illuminate\Console\Command;
use Illuminate\Log\LogManager;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(
    name: 'notifications:trigger',
    description: 'Triggers notification jobs for all relevant sessions',
)]
final class TriggerNotificationsCommand extends Command
{
    private LoggerInterface $logger;

    public function __construct(
        LogManager $logManager,
    ) {
        parent::__construct();

        $this->logger = $logManager->channel('discord_notifications');
    }

    public function handle(): int
    {
        $series = Series::query()->get();

        foreach ($series as $serie) {
            $seriesName = $serie->short_name;

            $this->logger->info("triggering notifications for [$seriesName]"); // @pest-mutate-ignore

            $notificationMinutes = $serie->notification_minutes;
            $now = now()->startOfMinute();
            $targetStart = $now->addMinutes($notificationMinutes)->startOfMinute();

            $sessions = $serie->sessions()
                ->with('round')
                ->where('starts_at', $targetStart)
                ->whereNull('notification_sent_at')
                ->get();

            if ($sessions->isEmpty()) {
                $this->logger->info("no sessions found for [$seriesName]"); // @pest-mutate-ignore

                continue;
            }

            $notificationTargets = $serie->notificationTargets()
                ->with('webhook', 'role')
                ->get();

            if ($notificationTargets->isEmpty()) {
                $this->logger->info("no targets found for [$seriesName]"); // @pest-mutate-ignore

                continue;
            }

            foreach ($sessions as $session) {
                foreach ($notificationTargets as $notificationTarget) {
                    $message = "dispatching notification job for [$seriesName]: [$session->name] ({$session->round->name}}) - {$notificationTarget->webhook->name}";
                    $this->logger->info($message); // @pest-mutate-ignore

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
