<?php

declare(strict_types=1);

namespace App\Http\Controllers\Webhooks;

use App\Http\Resources\WebhookResource;
use App\Models\Webhook;
use Inertia\Inertia;
use Inertia\Response;

final readonly class WebhookEditController
{
    public function __invoke(
        Webhook $webhook,
    ): Response {
        return Inertia::render('Webhooks/Edit', [
            'webhook' => WebhookResource::make($webhook),
        ]);
    }
}
