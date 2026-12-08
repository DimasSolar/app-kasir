<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // [code, name, price (Rp), stock]
        $catalog = [
            'Drinks' => [
                ['P001', 'Mineral Water 600ml', 4000, 100],
                ['P003', 'Sweet Tea Bottle', 5000, 60],
                ['P005', 'Mineral Water 1.5L', 7000, 80],
                ['P006', 'Cola Can 330ml', 8000, 70],
                ['P007', 'Orange Juice 250ml', 9000, 50],
                ['P008', 'Iced Coffee Bottle', 12000, 45],
                ['P009', 'Energy Drink', 11000, 40],
                ['P010', 'UHT Milk 1L', 17000, 40],
            ],
            'Food' => [
                ['P002', 'Instant Noodles', 3500, 80],
                ['P011', 'Instant Noodles Fried', 3800, 80],
                ['P012', 'White Bread Loaf', 16000, 25],
                ['P013', 'Biscuit Crackers', 9000, 50],
                ['P014', 'Chocolate Wafer', 2500, 90],
                ['P015', 'Potato Chips', 11000, 45],
                ['P016', 'Canned Sardines', 14000, 30],
                ['P017', 'Fried Rice Seasoning', 2000, 100],
            ],
            'Groceries' => [
                ['P004', 'Cooking Oil 1L', 18000, 30],
                ['P018', 'Rice 5kg', 72000, 20],
                ['P019', 'Granulated Sugar 1kg', 17000, 35],
                ['P020', 'Wheat Flour 1kg', 12000, 30],
                ['P021', 'Table Salt 250g', 3000, 60],
                ['P022', 'Sweet Soy Sauce 275ml', 13000, 35],
                ['P023', 'Chicken Eggs 1kg', 29000, 25],
                ['P024', 'Instant Coffee Sachet', 1500, 150],
            ],
            'Snacks' => [
                ['P025', 'Peanut Snack Pack', 6000, 60],
                ['P026', 'Cassava Chips', 8000, 50],
                ['P027', 'Candy Mix Bag', 5000, 70],
                ['P028', 'Chocolate Bar', 13000, 40],
                ['P029', 'Rice Crackers', 7500, 55],
                ['P030', 'Jelly Cup', 3000, 80],
            ],
            'Household' => [
                ['P031', 'Dish Soap 400ml', 11000, 30],
                ['P032', 'Laundry Detergent 800g', 24000, 25],
                ['P033', 'Floor Cleaner 800ml', 15000, 20],
                ['P034', 'Tissue Pack', 9000, 45],
                ['P035', 'Trash Bags 20pcs', 8000, 35],
                ['P036', 'Sponge Scrubber', 4000, 50],
            ],
            'Personal Care' => [
                ['P037', 'Bath Soap Bar', 4500, 60],
                ['P038', 'Shampoo Sachet', 1000, 200],
                ['P039', 'Toothpaste 120g', 14000, 40],
                ['P040', 'Toothbrush', 8000, 40],
                ['P041', 'Hand Sanitizer 100ml', 12000, 30],
                ['P042', 'Body Lotion 200ml', 22000, 20],
            ],
            'Stationery' => [
                ['P043', 'Ballpoint Pen', 3000, 100],
                ['P044', 'Notebook A5', 8000, 40],
                ['P045', 'Pencil HB', 2000, 80],
                ['P046', 'Eraser', 1500, 60],
                ['P047', 'Glue Stick', 5000, 40],
            ],
            'Frozen' => [
                ['P048', 'Frozen Nuggets 500g', 38000, 20],
                ['P049', 'Frozen Sausage 400g', 33000, 20],
                ['P050', 'Ice Cream Cup', 10000, 35],
            ],
        ];

        foreach ($catalog as $categoryName => $items) {
            $category = Category::firstOrCreate(['name' => $categoryName]);

            foreach ($items as [$code, $name, $price, $stock]) {
                Product::updateOrCreate(['code' => $code], [
                    'name' => $name,
                    'price' => $price,
                    'stock' => $stock,
                    'category_id' => $category->id,
                ]);
            }
        }
    }
}
