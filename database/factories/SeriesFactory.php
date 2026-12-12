<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\CalendarSyncStatus;
use App\Models\Series;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Series> */
final class SeriesFactory extends Factory
{
    protected $model = Series::class;

    public function definition(): array
    {
        return [
            'short_name' => $this->faker->word(),
            'full_name' => $this->faker->word(),
            'colour' => $this->faker->safeHexColor(),
            'notification_minutes' => $this->faker->randomNumber(),
            'calendar_url' => function (array $attributes) {
                /** @var string $name */
                $name = $attributes['short_name'];

                return "https://calendar.com/$name.ics";
            },
            'sync_status' => CalendarSyncStatus::PENDING,
        ];
    }

    public function failed(string $message = 'error'): self
    {
        return $this->state([
            'sync_status' => CalendarSyncStatus::FAILED,
            'sync_error' => $message,
        ]);
    }
}
