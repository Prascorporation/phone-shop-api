<?php

declare(strict_types=1);

namespace App\Http\Requests\Product;

use App\Http\Requests\ApiRequest;

class BulkInsertRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'products' => 'required|array|min:1',
            'products.*.phone_name' => 'required|string|max:255',
            'products.*.seller_id' => 'required|integer|exists:sellers,id',
            'products.*.display_size' => 'required|numeric|min:0',
            'products.*.quantity' => 'required|integer|min:0',
            'products.*.cost' => 'required|numeric|min:0',
        ];
    }
}
