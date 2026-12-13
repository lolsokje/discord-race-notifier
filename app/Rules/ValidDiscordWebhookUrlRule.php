<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final readonly class ValidDiscordWebhookUrlRule implements ValidationRule
{
    /**
     * @param  string  $value
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! str_starts_with($value, 'https://discord.com/api/webhooks/')) {
            $fail('The webhook URL must start with "https://discord.com/api/webhooks/"');
        }
    }
}
