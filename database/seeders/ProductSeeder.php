<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['code' => 'P001', 'name' => 'Mineral Water 600ml', 'price' => 4000, 'stock' => 100],
            ['code' => 'P002', 'name' => 'Instant Noodles', 'price' => 3500, 'stock' => 80],
            ['code' => 'P003', 'name' => 'Sweet Tea Bottle', 'price' => 5000, 'stock' => 60],
            ['code' => 'P004', 'name' => 'Cooking Oil 1L', 'price' => 18000, 'stock' => 30],
        ];

        foreach ($items as $item) {
            Product::updateOrCreate(['code' => $item['code']], $item);
        }
    }
}
