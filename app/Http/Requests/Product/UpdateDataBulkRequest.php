<?php

declare(strict_types=1);

namespace App\Http\Requests\Product;

use App\Http\Requests\ApiRequest;

class UpdateDataBulkRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|integer|exists:products,id',
            'cost' => 'required|numeric|min:0',
        ];
    }
}
