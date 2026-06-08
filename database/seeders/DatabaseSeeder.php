<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed master data categories FIRST (items depend on it)
        $this->call([
            CategorySeeder::class,
            ItemSeeder::class,
        ]);

        // Seed default admin user
        User::factory()->create([
            'name'     => 'Admin Frozeria',
            'email'    => 'admin@demo.com',
            'password' => bcrypt('password'),
        ]);
    }
}
