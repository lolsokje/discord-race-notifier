<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Testing\TestResponse;

final class TestingServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        TestResponse::macro('assertRedirectToLogin', function () {
            return $this->assertRedirectToRoute('auth.show');
        });
    }
}
