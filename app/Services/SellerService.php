<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Seller;
use App\Repositories\SellerRepository;

class SellerService
{
    public function __construct(
        private readonly SellerRepository $sellerRepository,
    ) {}

    public function create(string $sellerName): Seller
    {
        return $this->sellerRepository->create(['seller_name' => $sellerName]);
    }
}
