<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // SuperAdminSeeder::class,  // ← Comment/hapus ini karena users sudah ada
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
    }
}