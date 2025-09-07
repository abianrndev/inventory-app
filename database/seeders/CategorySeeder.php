<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;  // ← Pastikan ini ada!

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Electronic devices and gadgets'  // ← Ganti dari 'deskripsi'
            ],
            [
                'name' => 'Clothing',
                'description' => 'Apparel and fashion items'  // ← Ganti dari 'deskripsi'
            ],
            [
                'name' => 'Books',
                'description' => 'Books and educational materials'  // ← Ganti dari 'deskripsi'
            ],
            [
                'name' => 'Home & Garden',
                'description' => 'Home improvement and garden supplies'  // ← Ganti dari 'deskripsi'
            ],
            [
                'name' => 'Food & Beverages',
                'description' => 'Food and drink products'  // ← Ganti dari 'deskripsi'
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
