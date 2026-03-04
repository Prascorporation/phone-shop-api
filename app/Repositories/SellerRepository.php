<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Seller;

class SellerRepository
{
    public function create(array $data): Seller
    {
        return Seller::create($data);
    }

    public function exists(int $id): bool
    {
        return Seller::where('id', $id)->exists();
    }
}
