<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\WebhookFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * @property Collection<int, NotificationTarget> $notificationTargets
 */
final class Webhook extends Model
{
    /** @use HasFactory<WebhookFactory> */
    use HasFactory;

    /**
     * @return HasMany<NotificationTarget, $this>
     */
    public function notificationTargets(): HasMany
    {
        return $this->hasMany(NotificationTarget::class);
    }

    /**
     * @param  string  $childType
     */
    protected function childRouteBindingRelationshipName($childType): string
    {
        return match ($childType) {
            'target' => 'notificationTargets',
            default => parent::childRouteBindingRelationshipName($childType),
        };
    }
}
