<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CalendarSyncStatus;
use Database\Factories\SeriesFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
}
