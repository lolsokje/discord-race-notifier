<?php

declare(strict_types=1);

namespace App\Http\Controllers\Webhooks\NotificationTargets;

use App\Http\Requests\NotificationTargetRequest;
use App\Models\Webhook;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\RedirectResponse;

final readonly class NotificationTargetStoreController
{
    public function __invoke(
        Webhook $webhook,
        NotificationTargetRequest $request,
    ): RedirectResponse {
        $webhook->notificationTargets()->updateOrCreate(
            ['series_id' => $request->safe()->integer('series_id')],
            ['role_id' => $request->safe()->integer('role_id')]
        );

        Inertia::flash('success', 'Notification target has been stored');

        return to_route('webhooks.edit', $webhook);
    }
}
