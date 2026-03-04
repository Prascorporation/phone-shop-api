<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\SellerNotFoundException;
use App\Models\Product;
use App\Repositories\ProductRepository;
use App\Repositories\SellerRepository;
use Illuminate\Support\Collection;

class ProductService
{
    private const MIN_DISPLAY_SIZE = 5.0;

    public function __construct(
        private readonly ProductRepository $productRepository,
        private readonly SellerRepository $sellerRepository,
    ) {}

    public function create(array $data): Product
    {
        return $this->productRepository->create($data);
    }

    public function getBySellerIdWithLargeDisplay(int $sellerId): Collection
    {
        if (!$this->sellerRepository->exists($sellerId)) {
            throw new SellerNotFoundException($sellerId);
        }

        return $this->productRepository->getBySellerIdWithDisplaySizeAbove($sellerId, self::MIN_DISPLAY_SIZE);
    }

    public function updateCostByIds(array $ids, float $cost): int
    {
        return $this->productRepository->updateCostByIds($ids, $cost);
    }

    public function bulkInsert(array $products): void
    {
        $now = now();

        $records = collect($products)
            ->map(fn(array $item): array => [...$item, 'created_at' => $now, 'updated_at' => $now])
            ->all();

        $this->productRepository->bulkInsert($records);
    }
}
