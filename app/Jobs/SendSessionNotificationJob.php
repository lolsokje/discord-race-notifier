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
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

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

    public function handle(): void
    {
        $action = new BuildNotificationEmbed;

        if ($this->session->notification_sent_at !== null) {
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
            $this->release(delay: 60);
        }

        $this->session->update([
            'notification_sent_at' => now(),
        ]);
    }
}
