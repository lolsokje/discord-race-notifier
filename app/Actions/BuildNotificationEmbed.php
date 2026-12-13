<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\NotificationTarget;
use App\Models\Series;
use App\Models\Session;
use App\Value\Discord\ContainerComponent;
use App\Value\Discord\DiscordEmbed;
use App\Value\Discord\SeparatorComponent;
use App\Value\Discord\TextComponent;

final readonly class BuildNotificationEmbed
{
    public function handle(
        Series $series,
        Session $session,
        NotificationTarget $notificationTarget,
    ): DiscordEmbed {
        $role = $notificationTarget->role;
        $round = $session->round;
        $startsAt = $session->starts_at->timestamp;

        $title = "## $series->short_name: $session->name ($round->name)\nStarts soon!";
        $timestamp = "<t:$startsAt:f> (<t:$startsAt:R>)";

        $roleComponent = new TextComponent("<@&$role->discord_id>");

        $detailsComponent = ContainerComponent::new($series->colour)
            ->addComponent(new TextComponent($title))
            ->addComponent(new SeparatorComponent)
            ->addComponent(new TextComponent($timestamp));

        return DiscordEmbed::new()
            ->addComponent($roleComponent)
            ->addComponent($detailsComponent);
    }
}
