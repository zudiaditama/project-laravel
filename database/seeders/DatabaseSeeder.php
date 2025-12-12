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
        // Create test users
        User::factory()->create([
            'name' => 'Test Super Admin',
            'email' => 'superadmin@example.com',
            'password' => bcrypt('password'),
            'role' => 'superadmin',
            'status' => 'active',
        ]);

        User::factory()->create([
            'name' => 'Test Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        User::factory()->create([
            'name' => 'Test Citizen',
            'email' => 'citizen@example.com',
            'password' => bcrypt('password'),
            'role' => 'citizen',
            'status' => 'active',
        ]);

        // Create more test citizens
        User::factory(5)->create([
            'role' => 'citizen',
            'status' => 'active',
        ]);

        // Run seeders
        $this->call([
            CategorySeeder::class,
        ]);
    }
}
