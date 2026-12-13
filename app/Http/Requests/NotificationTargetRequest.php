<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class NotificationTargetRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'series_id' => ['required', 'exists:series,id'],
            'role_id' => ['required', 'exists:roles,id'],
        ];
    }
}
