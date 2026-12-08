<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\SeriesFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class Series extends Model
{
    /**
     * @use HasFactory<SeriesFactory>
     */
    use HasFactory;
}
