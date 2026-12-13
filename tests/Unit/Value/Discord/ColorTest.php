<?php

declare(strict_types=1);

use App\Value\Discord\Color;

mutates(Color::class);

test('converts the hex color to decimal', function (
    string $hex,
    int $result,
) {
    $this->assertEquals($result, Color::new($hex)->value);

    $this->assertEquals($result, Color::new("#$hex")->value);
})->with([
    ['hex' => '000000', 'result' => 0],
    ['hex' => 'FF0000', 'result' => 16711680],
    ['hex' => 'ff0000', 'result' => 16711680],
    ['hex' => '00FF00', 'result' => 65280],
    ['hex' => '00ff00', 'result' => 65280],
    ['hex' => '0000FF', 'result' => 255],
    ['hex' => '0000ff', 'result' => 255],
    ['hex' => 'FFFFFF', 'result' => 16777215],
    ['hex' => 'ffffff', 'result' => 16777215],
]);

test('throws an exception when the color does not match the required pattern', function (
    string $color,
) {
    $this->assertThrows(
        test: fn () => Color::new($color),
        expectedClass: InvalidArgumentException::class,
        expectedMessage: "Color [$color] does not match the required pattern",
    );
})->with([
    ['color' => '#12345'],
    ['color' => '#1234567'],
    ['color' => '12345'],
    ['color' => '1234567'],
    ['color' => '12345Q'],
]);
