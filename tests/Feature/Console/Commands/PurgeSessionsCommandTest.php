<?php

declare(strict_types=1);

use App\Console\Commands\PurgeSessionsCommand;
use App\Models\Round;
use App\Models\Session;

mutates(PurgeSessionsCommand::class);

test('purges rounds where all sessions are in the past', function () {
    $this->travelTo('2026-01-08 08:00:00');

    [$roundOne, $roundTwo, $roundThree, $roundFour] = Round::factory(4)->create();

    [$sessionOne, $sessionTwo] = Session::factory(2)
        ->for($roundOne)
        ->sequence(
            ['starts_at' => now()->subDay()->subHours(6), 'ends_at' => now()->subDay()->subHours(4)],
            ['starts_at' => now()->subDay()->subHours(2), 'ends_at' => now()->subDay()],
        )
        ->create();

    [$sessionThree, $sessionFour] = Session::factory(2)
        ->for($roundTwo)
        ->sequence(
            ['starts_at' => now()->subDay()->subHours(5), 'ends_at' => now()->subDay()->subHours(3)],
            ['starts_at' => now()->subHours(5), 'ends_at' => now()->subHours(3)],
        )
        ->create();

    [$sessionFive, $sessionSix] = Session::factory(2)
        ->for($roundFour)
        ->sequence(
            ['starts_at' => now()->subDays(2)->subHours(1), 'ends_at' => now()->subDays(2)],
            ['starts_at' => now()->subDay()->startOfDay(), 'ends_at' => now()->subDay()->endOfDay()],
        )
        ->create();

    $this->artisan('sessions:purge')
        ->assertOk();

    $this->assertModelMissing($sessionOne);
    $this->assertModelMissing($sessionTwo);
    $this->assertModelMissing($roundOne);

    $this->assertModelExists($roundTwo);
    $this->assertModelExists($sessionThree);
    $this->assertModelExists($sessionFour);

    // Three is deleted because it doesn't have any sessions
    $this->assertModelMissing($roundThree);

    $this->assertModelMissing($sessionFive);
    $this->assertModelMissing($sessionSix);
    $this->assertModelMissing($roundFour);
});
