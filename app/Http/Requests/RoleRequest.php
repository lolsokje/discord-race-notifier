<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class RoleRequest extends FormRequest
{
    public function rules(): array
    {
        $uniqueIdRule = Rule::unique('roles', 'discord_id');
        $uniqueNameRule = Rule::unique('roles', 'name');

        /** @var Role|null $role */
        $role = $this->route('role');

        if ($role) {
            $uniqueIdRule->ignoreModel($role);
            $uniqueNameRule->ignoreModel($role);
        }

        return [
            'discord_id' => ['required', $uniqueIdRule],
            'name' => ['required', $uniqueNameRule],
        ];
    }
}
