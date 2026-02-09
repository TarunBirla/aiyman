<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@healthmarket.com',
            'password' => Hash::make('admin123'),
            'phone' => '1234567890',
            'is_active' => true,
        ]);
    }
}