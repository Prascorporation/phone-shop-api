<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class SellerNotFoundException extends RuntimeException
{
    public function __construct(int $sellerId)
    {
        parent::__construct("Seller with id {$sellerId} not found.");
    }
}
