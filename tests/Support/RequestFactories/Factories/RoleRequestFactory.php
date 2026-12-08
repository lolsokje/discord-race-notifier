<?php

declare(strict_types=1);

namespace Tests\Support\RequestFactories\Factories;

use Database\Factories\RoleFactory;
use Tests\Support\RequestFactories\RequestFactory;

final class RoleRequestFactory extends RequestFactory
{
    protected function definition(): array
    {
        return new RoleFactory()->definition();
    }
}
