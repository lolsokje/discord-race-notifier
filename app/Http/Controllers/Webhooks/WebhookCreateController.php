<?php

declare(strict_types=1);

namespace App\Http\Controllers\Webhooks;

use Inertia\Inertia;
use Inertia\Response;

final readonly class WebhookCreateController
{
    public function __invoke(): Response
    {
        return Inertia::render('Webhooks/Create');
    }
}
