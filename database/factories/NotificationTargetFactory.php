<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\NotificationTarget;
use App\Models\Role;
use App\Models\Series;
use App\Models\Webhook;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<NotificationTarget> */
final class NotificationTargetFactory extends Factory
{
    protected $model = NotificationTarget::class;

    public function definition(): array
    {
        return [
            'webhook_id' => Webhook::factory(),
            'series_id' => Series::factory(),
            'role_id' => Role::factory(),
        ];
    }
}
