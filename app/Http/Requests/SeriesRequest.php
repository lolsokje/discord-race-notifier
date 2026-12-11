<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\ValidCalendarUrlRule;
use Illuminate\Foundation\Http\FormRequest;

final class SeriesRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'short_name' => ['required', 'max:255'],
            'full_name' => ['required', 'max:255'],
            'colour' => ['required', 'hex_color'],
            'notification_minutes' => ['required', 'integer', 'min:0'],
            'calendar_url' => ['required', new ValidCalendarUrlRule],
        ];
    }
}
