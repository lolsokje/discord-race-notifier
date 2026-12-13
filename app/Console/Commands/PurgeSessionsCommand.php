<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Session;
use Illuminate\Console\Command;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(
    name: 'sessions:purge',
    description: 'Purges all sessions whose startsAt lies in the past',
)]
final class PurgeSessionsCommand extends Command
{
    public function handle(): int
    {
        $sessions = Session::query()
            ->where('starts_at', '<=', now())
            ->get();

        foreach ($sessions as $session) {
            $session->delete();
        }

        return self::SUCCESS;
    }
}
