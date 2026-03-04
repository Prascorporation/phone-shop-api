<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        Product::insert([
            ['phone_name' => 'Samsung Galaxy S24 Ultra', 'seller_id' => 1, 'display_size' => 6.8, 'quantity' => 50, 'cost' => 1299.99, 'created_at' => $now, 'updated_at' => $now],
            ['phone_name' => 'iPhone 15 Pro Max', 'seller_id' => 2, 'display_size' => 6.7, 'quantity' => 40, 'cost' => 1199.99, 'created_at' => $now, 'updated_at' => $now],
            ['phone_name' => 'Google Pixel 8 Pro', 'seller_id' => 3, 'display_size' => 6.7, 'quantity' => 30, 'cost' => 999.99, 'created_at' => $now, 'updated_at' => $now],
            ['phone_name' => 'Xiaomi 14 Ultra', 'seller_id' => 1, 'display_size' => 6.73, 'quantity' => 25, 'cost' => 899.99, 'created_at' => $now, 'updated_at' => $now],
            ['phone_name' => 'OnePlus 12', 'seller_id' => 4, 'display_size' => 6.82, 'quantity' => 35, 'cost' => 799.99, 'created_at' => $now, 'updated_at' => $now],
            ['phone_name' => 'iPhone SE (2022)', 'seller_id' => 2, 'display_size' => 4.7, 'quantity' => 60, 'cost' => 429.99, 'created_at' => $now, 'updated_at' => $now],
            ['phone_name' => 'Samsung Galaxy A54', 'seller_id' => 5, 'display_size' => 6.4, 'quantity' => 70, 'cost' => 449.99, 'created_at' => $now, 'updated_at' => $now],
            ['phone_name' => 'Motorola Edge 40 Pro', 'seller_id' => 3, 'display_size' => 6.67, 'quantity' => 20, 'cost' => 699.99, 'created_at' => $now, 'updated_at' => $now],
            ['phone_name' => 'Sony Xperia 1 V', 'seller_id' => 4, 'display_size' => 6.5, 'quantity' => 15, 'cost' => 1099.99, 'created_at' => $now, 'updated_at' => $now],
            ['phone_name' => 'Nokia G60 5G', 'seller_id' => 5, 'display_size' => 6.58, 'quantity' => 45, 'cost' => 349.99, 'created_at' => $now, 'updated_at' => $now],
            ['phone_name' => 'Realme GT 5 Pro', 'seller_id' => 1, 'display_size' => 6.78, 'quantity' => 28, 'cost' => 599.99, 'created_at' => $now, 'updated_at' => $now],
            ['phone_name' => 'Asus ROG Phone 7', 'seller_id' => 2, 'display_size' => 6.78, 'quantity' => 18, 'cost' => 999.99, 'created_at' => $now, 'updated_at' => $now],
            ['phone_name' => 'Oppo Find X6 Pro', 'seller_id' => 3, 'display_size' => 6.82, 'quantity' => 22, 'cost' => 1099.99, 'created_at' => $now, 'updated_at' => $now],
            ['phone_name' => 'Vivo X90 Pro', 'seller_id' => 4, 'display_size' => 6.78, 'quantity' => 17, 'cost' => 849.99, 'created_at' => $now, 'updated_at' => $now],
            ['phone_name' => 'iPhone 14', 'seller_id' => 5, 'display_size' => 6.1, 'quantity' => 55, 'cost' => 799.99, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
