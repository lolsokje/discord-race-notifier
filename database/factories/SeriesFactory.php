<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Series;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Series> */
final class SeriesFactory extends Factory
{
    protected $model = Series::class;

    public function definition(): array
    {
        return [
            'short_name' => $this->faker->name(),
            'full_name' => $this->faker->name(),
            'colour' => $this->faker->safeHexColor(),
            'notification_minutes' => $this->faker->randomNumber(),
        ];
    }
}
