<?php

declare(strict_types=1);

use App\Http\RequestNormalisers\SeriesRequestNormaliser;

mutates(SeriesRequestNormaliser::class);

test('normalises the request', function () {
    $data = [
        'calendar_url' => 'webcal://calendar.com/f1.ics',
    ];

    $normalised = new SeriesRequestNormaliser()->normaliseRequest($data);

    $this->assertEquals('https://calendar.com/f1.ics', $normalised['calendar_url']);
});
