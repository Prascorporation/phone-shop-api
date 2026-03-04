<?php

declare(strict_types=1);

namespace App\Http\Requests\Seller;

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
            'seller_name' => 'required|string|max:255',
        ];
    }
}
