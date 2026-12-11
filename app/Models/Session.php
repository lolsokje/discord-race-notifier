<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\SessionType;
use Database\Factories\SessionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property Round $round
 */
final class Session extends Model
{
    /** @use HasFactory<SessionFactory> */
    use HasFactory;

    protected $casts = [
        'starts_at' => 'immutable_datetime',
        'ends_at' => 'immutable_datetime',
        'type' => SessionType::class,
    ];

    /**
     * @return BelongsTo<Round, $this>
     */
    public function round(): BelongsTo
    {
        return $this->belongsTo(Round::class);
    }
}
