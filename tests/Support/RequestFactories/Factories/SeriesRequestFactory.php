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
        $data = new SeriesFactory()->definition();

        $data['calendar_url'] = 'webcal://calendar.com/f1.ics';

        return $data;
    }

    public function validationTestCases(): array
    {
        return [
            [$this->namesTooLong()],
            [$this->colourNotHex()],
            [$this->notificationMinutesNegative()],
            [$this->invalidUrlStart()],
            [$this->invalidUrlEnd()],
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

    public function invalidUrlStart(): self
    {
        return $this->invalidState([
            'calendar_url' => 'www.calendar.com/calendar.ics',
        ]);
    }

    public function invalidUrlEnd(): self
    {
        return $this->invalidState([
            'calendar_url' => 'webcal://www.calendar.com/calendar',
        ]);
    }
}
