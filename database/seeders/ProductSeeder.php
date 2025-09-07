<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;  // ← Pastikan ini ada!

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop HP Pavilion',
                'sku' => 'ELEC-001',
                'description' => 'High performance laptop for work and gaming',
                'category_id' => 1,
                'price' => 15000000,
                'stock_quantity' => 25,
                'minimum_stock' => 5,
                'unit' => 'pcs'
            ],
            [
                'name' => 'T-Shirt Cotton',
                'sku' => 'CLTH-001',
                'description' => 'Comfortable cotton t-shirt',
                'category_id' => 2,
                'price' => 150000,
                'stock_quantity' => 100,
                'minimum_stock' => 20,
                'unit' => 'pcs'
            ],
            [
                'name' => 'Laravel Programming Book',
                'sku' => 'BOOK-001',
                'description' => 'Complete guide to Laravel development',
                'category_id' => 3,
                'price' => 250000,
                'stock_quantity' => 50,
                'minimum_stock' => 10,
                'unit' => 'pcs'
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
