<?php

declare(strict_types=1);


namespace Inventory\Products\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StoreProductRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'category_id' => ['required', 'uuid'],
            'sku' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:200'],
            'barcode' => ['nullable', 'string', 'max:100'],
            'unit_of_measure' => ['required', 'string', 'max:30'],
            'is_perishable' => ['boolean'],
            'stock_min' => ['required', 'integer', 'min:0'],
            'stock_max' => ['required', 'integer', 'gte:stock_min'],
            'image_path' => ['nullable', 'string'],
        ];
    }
}
