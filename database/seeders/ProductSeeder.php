<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['code' => 'P001', 'name' => 'Mineral Water 600ml', 'category' => 'Drinks', 'price' => 4000, 'stock' => 100],
            ['code' => 'P002', 'name' => 'Instant Noodles', 'category' => 'Food', 'price' => 3500, 'stock' => 80],
            ['code' => 'P003', 'name' => 'Sweet Tea Bottle', 'category' => 'Drinks', 'price' => 5000, 'stock' => 60],
            ['code' => 'P004', 'name' => 'Cooking Oil 1L', 'category' => 'Groceries', 'price' => 18000, 'stock' => 30],
        ];

        foreach ($items as $item) {
            $category = Category::firstOrCreate(['name' => $item['category']]);
            unset($item['category']);
            $item['category_id'] = $category->id;

            Product::updateOrCreate(['code' => $item['code']], $item);
        }
    }
}
