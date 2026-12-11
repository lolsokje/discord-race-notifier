<?php

declare(strict_types=1);

use App\Enums\SessionType;

test('fromSession returns the correct value', function (
    string $session,
    SessionType $expectedType,
) {
    $this->assertEquals($expectedType, SessionType::fromSession($session));
})->with([
    ['session' => 'Free Practice 1', 'expectedType' => SessionType::PRACTICE],
    ['session' => 'Night practice', 'expectedType' => SessionType::PRACTICE],
    ['session' => 'Practice', 'expectedType' => SessionType::PRACTICE],
    ['session' => 'Qualifying', 'expectedType' => SessionType::QUALIFYING],
    ['session' => 'Qualifying practice', 'expectedType' => SessionType::QUALIFYING],
    ['session' => 'Sprint qualifying', 'expectedType' => SessionType::QUALIFYING],
    ['session' => 'Race', 'expectedType' => SessionType::RACE],
    ['session' => 'Sprint race', 'expectedType' => SessionType::RACE],
    ['session' => 'No match', 'expectedType' => SessionType::RACE],
]);
