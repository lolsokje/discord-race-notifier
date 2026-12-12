<?php

declare(strict_types=1);

namespace App\Enums;

use App\Contracts\HasLabel;

enum CalendarSyncStatus: string implements HasLabel
{
    case PENDING = 'pending';
    case SYNCED = 'synced';
    case SYNCING = 'syncing';
    case FAILED = 'failed';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
