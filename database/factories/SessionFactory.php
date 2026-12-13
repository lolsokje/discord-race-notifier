<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\SessionType;
use App\Models\Round;
use App\Models\Session;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/** @extends Factory<Session> */
final class SessionFactory extends Factory
{
    protected $model = Session::class;

    public function definition(): array
    {
        return [
            'uid' => $this->faker->uuid(),
            'round_id' => Round::factory(),
            'name' => $this->faker->name(),
            'starts_at' => Carbon::now(),
            'ends_at' => Carbon::now(),
            'type' => $this->faker->randomElement(SessionType::cases())->value,
            'notification_sent_at' => null,
        ];
    }
}
