<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::query()->insert([
            [
                'name' => 'iPhone 15',
                'sku' => 'IPHONE-15',
                'price' => 499990,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'AirPods Pro',
                'sku' => 'AIRPODS-PRO',
                'price' => 129990,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Apple Watch',
                'sku' => 'APPLE-WATCH',
                'price' => 219990,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
