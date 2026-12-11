<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Round;
use App\Models\Series;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Round> */
final class RoundFactory extends Factory
{
    protected $model = Round::class;

    public function definition(): array
    {
        return [
            'series_id' => Series::factory(),
            'name' => $this->faker->name(),
        ];
    }
}
