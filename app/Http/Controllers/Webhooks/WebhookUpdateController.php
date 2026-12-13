<?php

declare(strict_types=1);

namespace App\Http\Controllers\Webhooks;

use App\Http\Requests\WebhookRequest;
use App\Models\Webhook;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

final readonly class WebhookUpdateController
{
    public function __invoke(
        Webhook $webhook,
        WebhookRequest $request,
    ): RedirectResponse {
        $webhook->update($request->validated());

        Inertia::flash('success', 'Webhook has been updated');

        return to_route('webhooks.edit', $webhook);
    }
}
