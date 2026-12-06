<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Pest\Arch\Expectations\Targeted;
use Pest\Arch\Support\FileLineFinder;
use PHPUnit\Architecture\Elements\ObjectDescription;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(LazilyRefreshDatabase::class)
    ->in('Feature', 'Unit');

expect()->extend('toNotHaveStaticMethods', function () {
    return Targeted::make(
        $this,
        function (ObjectDescription $object): bool {
            if (! isset($object->reflectionClass)) {
                return true;
            }

            foreach ($object->reflectionClass->getMethods() as $method) {
                // Ignore inherited methods from parent classes (like Eloquent\Model)
                if ($method->getDeclaringClass()->getName() !== $object->reflectionClass->getName()) {
                    continue;
                }

                // If a static method is found, fail the expectation
                if ($method->isStatic()) {
                    return false;
                }
            }

            return true;
        },
        'to have no static methods',
        FileLineFinder::where(fn (string $line): bool => str_contains($line, 'class')),
    );
});
