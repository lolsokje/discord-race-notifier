<?php

declare(strict_types=1);

namespace Tests\Support\RequestFactories;

use Database\Factories\RoleFactory;
use Tests\Support\RequestFactory;

final class RoleRequestFactory extends RequestFactory
{
    protected function definition(): array
    {
        return new RoleFactory()->definition();
    }
}
