<?php

namespace Database\Seeders;

use App\Models\Seller;
use Illuminate\Database\Seeder;

class SellerSeeder extends Seeder
{
    public function run(): void
    {
        $sellers = [
            ['seller_name' => 'TechWorld Shop'],
            ['seller_name' => 'GadgetHub'],
            ['seller_name' => 'MobilePro Store'],
            ['seller_name' => 'PhoneZone'],
            ['seller_name' => 'SmartDevice Market'],
        ];

        foreach ($sellers as $seller) {
            Seller::create($seller);
        }
    }
}
