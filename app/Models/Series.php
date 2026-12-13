<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CalendarSyncStatus;
use Database\Factories\SeriesFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Collection;

/**
 * @property Collection<int, Round> $rounds
 */
final class Series extends Model
{
    /**
     * @use HasFactory<SeriesFactory>
     */
    use HasFactory;

    protected $casts = [
        'sync_status' => CalendarSyncStatus::class,
    ];

    /**
     * @return HasMany<Round, $this>
     */
    public function rounds(): HasMany
    {
        return $this->hasMany(Round::class);
    }

    /**
     * @return HasManyThrough<Session, Round, $this>
     */
    public function sessions(): HasManyThrough
    {
        return $this->hasManyThrough(Session::class, Round::class);
    }

    /**
     * @return HasMany<NotificationTarget, $this>
     */
    public function notificationTargets(): HasMany
    {
        return $this->hasMany(NotificationTarget::class);
    }
}
