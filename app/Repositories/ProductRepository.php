<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Support\Collection;

class ProductRepository
{
    public function create(array $data): Product
    {
        return Product::create($data);
    }

    public function getBySellerIdWithDisplaySizeAbove(int $sellerId, float $minDisplaySize): Collection
    {
        return Product::join('sellers', 'products.seller_id', '=', 'sellers.id')
            ->where('products.seller_id', $sellerId)
            ->where('products.display_size', '>', $minDisplaySize)
            ->select('products.phone_name', 'sellers.seller_name')
            ->get();
    }

    public function updateCostByIds(array $ids, float $cost): int
    {
        return Product::whereIn('id', $ids)->update(['cost' => $cost]);
    }

    public function bulkInsert(array $records): void
    {
        Product::insert($records);
    }
}
