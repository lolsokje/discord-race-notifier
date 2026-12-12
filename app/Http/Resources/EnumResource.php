<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Contracts\HasLabel;
use BackedEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin BackedEnum
 */
final class EnumResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = [
            'name' => $this->name,
            'value' => $this->value,
        ];

        if ($this->resource instanceof HasLabel) {
            $data['label'] = $this->resource->label();
        }

        return $data;
    }
}
