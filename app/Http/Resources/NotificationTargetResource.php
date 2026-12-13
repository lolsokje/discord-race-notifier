<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\NotificationTarget;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin NotificationTarget */
final class NotificationTargetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'series' => new SeriesResource($this->whenLoaded('series')),
            'role' => new RoleResource($this->whenLoaded('role')),
        ];
    }
}
