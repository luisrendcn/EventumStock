<?php

declare(strict_types=1);


namespace Inventory\Inventory\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class TransferHttpRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'product_id' => ['required', 'uuid'],
            'from_location_id' => ['required', 'uuid', 'different:to_location_id'],
            'to_location_id' => ['required', 'uuid'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['nullable', 'string'],
        ];
    }
}
