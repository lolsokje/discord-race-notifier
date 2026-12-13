<?php

declare(strict_types=1);

use App\Actions\BuildNotificationEmbed;
use App\Models\NotificationTarget;
use App\Models\Role;
use App\Models\Round;
use App\Models\Series;
use App\Models\Session;

mutates(BuildNotificationEmbed::class);

test('returns the correct object', function () {
    $series = Series::factory()->create([
        'short_name' => 'F1',
    ]);
    $round = Round::factory()
        ->for($series)
        ->create([
            'name' => 'Australian Grand Prix',
        ]);
    $session = Session::factory()
        ->for($round)
        ->create([
            'name' => 'Free Practice 1',
            'starts_at' => '2026-01-01 08:00:00',
        ]);

    $role = Role::factory()->create(['discord_id' => 123]);
    $target = NotificationTarget::factory()
        ->for($series)
        ->for($role)
        ->create();

    $embed = new BuildNotificationEmbed()->handle(
        series: $series,
        session: $session,
        notificationTarget: $target,
    )->toArray();

    $baseComponents = $embed['components'];

    $this->assertCount(2, $baseComponents);

    $this->assertEquals('<@&123>', $baseComponents[0]['content']);

    $components = $baseComponents[1];

    $this->assertCount(3, $components);

    $detailsComponent = $components['components'][0];

    $this->assertStringContainsString('F1: Free Practice 1 (Australian Grand Prix)', $detailsComponent['content']);
    $this->assertStringContainsString('Starts soon!', $detailsComponent['content']);

    $this->assertTrue($components['components'][1]['divider']);

    $timeComponent = $components['components'][2];

    $this->assertEquals('<t:1767254400:f> (<t:1767254400:R>)', $timeComponent['content']);
});
