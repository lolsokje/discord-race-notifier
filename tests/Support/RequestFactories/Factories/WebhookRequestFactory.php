<?php

declare(strict_types=1);

namespace Tests\Support\RequestFactories\Factories;

use Tests\Support\RequestFactories\Contracts\ValidatesRequests;
use Tests\Support\RequestFactories\RequestFactory;

final class WebhookRequestFactory extends RequestFactory implements ValidatesRequests
{
    protected function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            'webhook_url' => "https://discord.com/api/webhooks/{$this->faker->uuid()}",
        ];
    }

    public function validationTestCases(): array
    {
        return [
            [$this->fieldsTooLong()],
            [$this->invalidWebhookUrl()],
        ];
    }

    private function fieldsTooLong(): self
    {
        return $this->invalidState([
            'name' => str_repeat('a', 256),
            'webhook_url' => 'https://discord.com/api/webhooks/'.str_repeat('a', 256),
        ]);
    }

    private function invalidWebhookUrl(): self
    {
        return $this->invalidState([
            'webhook_url' => 'https://discord.com/webhooks/',
        ]);
    }
}
