<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@denilapp.com',
            'no_hp' => '081234567890',
            'foto' => null,
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        
        // Create test user
        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'no_hp' => '089876543210',
            'foto' => null,
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
    }
}
