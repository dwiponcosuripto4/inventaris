<?php

namespace Database\Factories;

use App\Models\Barang;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Barang>
 */
class BarangFactory extends Factory
{
    protected $model = Barang::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $units = ['pcs', 'unit', 'set', 'buah', 'box'];

        return [
            'code' => 'BRG-' . fake()->unique()->numerify('######'),
            'name' => fake()->randomElement([
                'Laptop Dell',
                'Printer HP',
                'Meja Kerja',
                'Kursi Kantor',
                'Monitor LG',
                'AC Sharp',
                'Proyektor',
                'Scanner Canon',
                'Lemari Arsip',
                'Whiteboard',
                'Speaker',
                'Keyboard Logitech'
            ]),
            'category_id' => fake()->numberBetween(1, 5), // Asumsi ada 5 kategori
            'location_id' => fake()->numberBetween(1, 5), // Asumsi ada 5 lokasi
            'stock' => fake()->numberBetween(0, 100),
            'unit' => fake()->randomElement($units),
            'description' => fake()->sentence(10),
        ];
    }
}
