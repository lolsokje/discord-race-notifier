<?php

declare(strict_types=1);

namespace Tests\Support\RequestFactories\Contracts;

interface ValidatesRequests
{
    public function validationTestCases(): array;
}
