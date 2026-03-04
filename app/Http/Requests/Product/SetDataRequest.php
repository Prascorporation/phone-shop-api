<?php

declare(strict_types=1);

namespace App\Http\Requests\Product;

use App\Http\Requests\ApiRequest;

class SetDataRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone_name' => 'required|string|max:255',
            'seller_id' => 'required|integer|exists:sellers,id',
            'display_size' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'cost' => 'required|numeric|min:0',
        ];
    }
}
