<?php

declare(strict_types=1);

use App\Console\Commands\PurgeSessionsCommand;
use App\Models\Session;

mutates(PurgeSessionsCommand::class);

test('purges past sessions', function () {
    $this->travelTo('2026-01-08 08:00:00');

    [$sessionOne, $sessionTwo, $sessionThree] = Session::factory(3)
        ->sequence(
            ['starts_at' => now()->subDay()],
            ['starts_at' => now()->subHour()],
            ['starts_at' => now()->addHour()],
        )
        ->create();

    $this->artisan('sessions:purge')
        ->assertOk();

    $this->assertModelMissing($sessionOne);
    $this->assertModelMissing($sessionTwo);
    $this->assertModelExists($sessionThree);
});
