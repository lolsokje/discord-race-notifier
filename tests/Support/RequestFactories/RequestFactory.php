<?php

declare(strict_types=1);

namespace Tests\Support\RequestFactories;

use Faker\Generator;
use Illuminate\Support\Arr;

abstract class RequestFactory
{
    protected Generator $faker;

    private array $states = [];

    private array $invalidKeys = [];

    public function __construct()
    {
        $this->faker = fake();
    }

    abstract protected function definition(): array;

    public static function new(): static
    {
        return new static;
    }

    public function state(array $state): static
    {
        $clone = clone $this;
        $clone->states[] = $state;

        return $clone;
    }

    public function invalidState(array $state): static
    {
        $this->invalidKeys = array_keys($state);

        return $this->state($state);
    }

    public function create(array $overrides = []): array
    {
        $data = $this->definition();

        foreach ([...$this->states, $overrides] as $state) {
            foreach ($state as $key => $value) {
                Arr::set($data, $key, $value);
            }
        }

        return $data;
    }

    public function invalidKeys(): array
    {
        return $this->invalidKeys;
    }
}
