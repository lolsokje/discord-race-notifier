<?php

declare(strict_types=1);

namespace Tests\Support\RequestFactories\Factories;

use Database\Factories\SeriesFactory;
use Tests\Support\RequestFactories\Contracts\ValidatesRequests;
use Tests\Support\RequestFactories\RequestFactory;

final class SeriesRequestFactory extends RequestFactory implements ValidatesRequests
{
    protected function definition(): array
    {
        return new SeriesFactory()->definition();
    }

    public function validationTestCases(): array
    {
        return [
            [$this->namesTooLong()],
            [$this->colourNotHex()],
            [$this->notificationMinutesNegative()],
        ];
    }

    public function namesTooLong(): self
    {
        return $this->invalidState([
            'short_name' => str_repeat('a', 256),
            'full_name' => str_repeat('a', 256),
        ]);
    }

    public function colourNotHex(): self
    {
        return $this->invalidState([
            'colour' => '123456',
        ]);
    }

    public function notificationMinutesNegative(): self
    {
        return $this->invalidState([
            'notification_minutes' => -1,
        ]);
    }
}
