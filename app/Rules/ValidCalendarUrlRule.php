<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final class ValidCalendarUrlRule implements ValidationRule
{
    /**
     * @param  string  $value
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! str_starts_with($value, 'https://') && ! str_starts_with($value, 'webcal://')) {
            $fail('The :attribute must start with either "webcal://" or "https://".');
        }

        if (! str_ends_with($value, '.ics')) {
            $fail('The :attribute must end with ".ics".');
        }
    }
}
