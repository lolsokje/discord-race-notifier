<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\ValidDiscordWebhookUrlRule;
use Illuminate\Foundation\Http\FormRequest;

final class WebhookRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'max:255'],
            'webhook_url' => ['required', new ValidDiscordWebhookUrlRule, 'max:255'],
        ];
    }
}
