<?php

namespace Database\Factories;

use App\Models\Clothe;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Clothe>
 */
class ClotheFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_pakaian' => fake()->word(),
            'ukuran' => fake()->randomElement(['S', 'M', 'L', 'XL']),
            'stok' => fake()->numberBetween(1, 50),
            'harga' => fake()->numberBetween(10000, 500000),
        ];
    }
}
