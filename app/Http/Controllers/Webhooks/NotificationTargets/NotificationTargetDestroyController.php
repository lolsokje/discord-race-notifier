<?php

declare(strict_types=1);

namespace App\Http\Controllers\Webhooks\NotificationTargets;

use App\Models\NotificationTarget;
use App\Models\Webhook;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

final readonly class NotificationTargetDestroyController
{
    public function __invoke(
        Webhook $webhook,
        NotificationTarget $target,
    ): Response {
        $target->delete();

        Inertia::flash('success', 'Target has been deleted');

        return response()->json();
    }
}
