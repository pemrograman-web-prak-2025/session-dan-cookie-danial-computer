<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah admin sudah ada
        if (!User::where('email', 'admin@fintrack.com')->exists()) {
            User::create([
                'name' => 'Admin FinTrack',
                'email' => 'admin@fintrack.com',
                'password' => Hash::make('admin123'), // password default
                'role' => 'admin', // role admin
            ]);
        }
    }
}
