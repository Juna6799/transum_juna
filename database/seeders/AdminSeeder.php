<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah admin sudah ada
        if (!User::where('email', 'admin@transum.com')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@transum.com',
                'password' => Hash::make('password123'),
                'phone' => '08123456789',
                'is_admin' => true,
            ]);
        }
    }
}
