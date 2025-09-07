<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;  // ← Pastikan ini ada!
use Illuminate\Support\Facades\Hash;  // ← Pastikan ini ada!

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@inventory.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin', // sesuaikan dengan yang di User model
        ]);

        User::create([
            'name' => 'Admin User',
            'email' => 'admin@inventory.com', 
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }
}
