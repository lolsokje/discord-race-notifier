<?php

declare(strict_types=1);

namespace App\Http\Controllers\Webhooks;

use App\Http\Resources\WebhookResource;
use App\Models\Webhook;
use Inertia\Inertia;
use Inertia\Response;

final readonly class WebhookIndexController
{
    public function __invoke(): Response
    {
        $webhooks = Webhook::query()
            ->orderBy('name')
            ->paginate(10);

        return Inertia::render('Webhooks/Index', [
            'webhooks' => WebhookResource::collection($webhooks),
        ]);
    }
}
