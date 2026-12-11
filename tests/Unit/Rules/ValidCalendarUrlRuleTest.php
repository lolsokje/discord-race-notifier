<?php

declare(strict_types=1);

use App\Rules\ValidCalendarUrlRule;

mutates(ValidCalendarUrlRule::class);

test('returns the correct result', function (
    string $value,
    bool $passes,
) {
    $validator = Validator::make(
        ['value' => $value],
        ['value' => new ValidCalendarUrlRule],
    );

    $this->assertEquals($passes, $validator->passes());
})->with([
    ['value' => 'https://calendar.com/f1.ics', 'passes' => true],
    ['value' => 'webcal://calendar.com/f1.ics', 'passes' => true],
    ['value' => 'https://calendar.com/f1', 'passes' => false],
    ['value' => 'webcal://calendar.com/f1', 'passes' => false],
    ['value' => 'calendar.com/f1.ics', 'passes' => false],
]);
