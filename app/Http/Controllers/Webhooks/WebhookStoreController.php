<?php

declare(strict_types=1);

namespace App\Http\Controllers\Webhooks;

use App\Http\Requests\WebhookRequest;
use App\Models\Webhook;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

final readonly class WebhookStoreController
{
    public function __invoke(
        WebhookRequest $request,
    ): RedirectResponse {
        $webhook = Webhook::create($request->validated());

        Inertia::flash('success', 'Webhook has been created');

        return to_route('webhooks.edit', $webhook);
    }
}
