<?php

namespace Database\Factories;

use App\Enums\Plataforma;
use App\Models\Categoria;
use App\Models\Producte;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producte>
 */
class ProducteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $plataforma = fake()->randomElement(Plataforma::cases());
        return [
            'sku' => $this->generarCodi($plataforma),
            'nom' => fake()->unique()->words(3, true),
            'plataforma' => $plataforma,
            'preu_venda' => fake()->randomFloat(2, 10, 100),
            'categoria_id' => Categoria::inRandomOrder()->first()->id,
        ];
    }
    private function generarCodi(Plataforma $plataforma): string
    {
        $prefix = substr($plataforma->value, 0, 3);
        $numeros = fake()->unique()->numerify('#####');

        return $prefix . '-' . $numeros;
    }
}
