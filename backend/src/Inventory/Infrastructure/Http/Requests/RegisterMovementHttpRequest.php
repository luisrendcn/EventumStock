<?php

declare(strict_types=1);


namespace Inventory\Inventory\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class RegisterMovementHttpRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'product_id' => ['required', 'uuid'],
            'location_id' => ['required', 'uuid'],
            'quantity' => ['required', 'integer', 'min:1'],
            'batch_id' => ['nullable', 'uuid'],
            'reason' => ['nullable', 'string'],
        ];
    }
}
