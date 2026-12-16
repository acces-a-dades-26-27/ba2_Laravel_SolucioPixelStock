<?php

namespace Database\Seeders;

use App\Models\Producte;
use App\Models\User;
use Database\Factories\ProducteFactory;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        $this->call(CategoriaSeeder::class);
        Producte::factory(30)->create();
    }
}
