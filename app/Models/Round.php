<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\RoundFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * @property Series $series
 * @property Collection<int, Session> $sessions
 */
final class Round extends Model
{
    /** @use HasFactory<RoundFactory> */
    use HasFactory;

    protected $casts = [
        'start_date' => 'immutable_date',
        'end_date' => 'immutable_date',
    ];

    /**
     * @return BelongsTo<Series, $this>
     */
    public function series(): BelongsTo
    {
        return $this->belongsTo(Series::class);
    }

    /**
     * @return HasMany<Session, $this>
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }
}
