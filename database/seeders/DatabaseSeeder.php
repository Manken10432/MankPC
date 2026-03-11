<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuario administrador
        User::factory()->create([
            'name' => 'Admin MankPC',
            'email' => 'admin@mankpc.com',
            'password' => bcrypt('password'),
        ]);

        // Llamar a otros seeders
        $this->call([
            CategorySeeder::class,
            ServiceSeeder::class,
            InquirySeeder::class,
        ]);
    }
}
