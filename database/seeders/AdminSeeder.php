<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin 1',
            'email' => 'zriel@example.com',
            'password' => Hash::make('123456'),
            'email_verified_at' => now(),
            'role' => 'admin',
        ]);
    }
}
