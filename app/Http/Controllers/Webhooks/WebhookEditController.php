<?php

declare(strict_types=1);

namespace App\Http\Controllers\Webhooks;

use App\Http\Resources\NotificationTargetResource;
use App\Http\Resources\RoleResource;
use App\Http\Resources\SeriesResource;
use App\Http\Resources\WebhookResource;
use App\Models\Role;
use App\Models\Series;
use App\Models\Webhook;
use Inertia\Inertia;
use Inertia\Response;

final readonly class WebhookEditController
{
    public function __invoke(
        Webhook $webhook,
    ): Response {
        $notificationTargets = $webhook->notificationTargets()
            ->with('series', 'role')
            ->get();

        $series = Series::query()
            ->orderBy('full_name')
            ->get();

        $roles = Role::query()
            ->orderBy('name')
            ->get();

        return Inertia::render('Webhooks/Edit', [
            'webhook' => WebhookResource::make($webhook),
            'notification_targets' => NotificationTargetResource::collection($notificationTargets),
            'series' => SeriesResource::collection($series),
            'roles' => RoleResource::collection($roles),
        ]);
    }
}
