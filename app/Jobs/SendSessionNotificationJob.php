<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Actions\BuildNotificationEmbed;
use App\Models\NotificationTarget;
use App\Models\Series;
use App\Models\Session;
use Http;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Log\LogManager;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Sentry;
use Throwable;

final class SendSessionNotificationJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 10;

    public function __construct(
        private readonly Series $series,
        private readonly Session $session,
        private readonly NotificationTarget $target,
    ) {
        $this->queue = 'notifications';
    }

    public function handle(
        LogManager $logManager,
    ): void {
        $logger = $logManager->channel('discord_notifications');
        $logKey = "[{$this->series->short_name}]: [{$this->session->name}] ({$this->session->round->name}) - [{$this->target->webhook->name}]";

        $logger->info("handling notification for $logKey"); // @pest-mutate-ignore

        $action = new BuildNotificationEmbed;

        if ($this->session->notification_sent_at !== null) {
            $logger->info("notification already sent for $logKey"); // @pest-mutate-ignore

            return;
        }

        $webhookUrl = $this->target->webhook->webhook_url;

        $embed = $action->handle(
            series: $this->series,
            session: $this->session,
            notificationTarget: $this->target,
        );

        $response = Http::post(
            url: $webhookUrl.'?with_components=true',
            data: $embed->toArray(),
        );

        if (! $response->successful()) {
            $logger->warning("webhook call failed for $logKey, trying again in 60 seconds"); // @pest-mutate-ignore

            $this->release(delay: 60);

            return;
        }

        $logger->info("notification sent successfully for $logKey"); // @pest-mutate-ignore

        $this->session->update([
            'notification_sent_at' => now(),
        ]);
    }

    public function failed(Throwable $exception): void
    {
        Sentry::captureException($exception);
    }
}
