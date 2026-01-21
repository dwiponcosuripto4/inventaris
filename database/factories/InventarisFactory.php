<?php

namespace Database\Factories;

use App\Models\Barang;
use App\Models\Inventaris;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inventaris>
 */
class InventarisFactory extends Factory
{
    protected $model = Inventaris::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'item_id' => fake()->numberBetween(1, 30), // Asumsi ada 30 barang
            'user_id' => User::inRandomOrder()->first()->id ?? 1, // Ambil user yang ada
            'type' => fake()->randomElement(['in', 'out']),
            'quantity' => fake()->numberBetween(1, 50),
            'note' => fake()->optional(0.6)->sentence(),
        ];
    }
}
