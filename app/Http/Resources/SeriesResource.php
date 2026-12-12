<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Series;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Series */
final class SeriesResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'short_name' => $this->short_name,
            'full_name' => $this->full_name,
            'colour' => $this->colour,
            'notification_minutes' => $this->notification_minutes,
            'calendar_url' => $this->calendar_url,
            'sync_status' => EnumResource::make($this->sync_status),
            'sync_error' => $this->sync_error,
        ];
    }
}
