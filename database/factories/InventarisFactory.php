<?php

namespace Database\Factories;

use App\Models\Barang;
use App\Models\Inventaris;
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
        $lokasi = [
            'Ruang Direktur',
            'Ruang Manager',
            'Ruang Staff',
            'Ruang Meeting',
            'Ruang Server',
            'Gudang A',
            'Gudang B',
            'Laboratorium',
            'Ruang Produksi',
            'Kantor Pusat',
            'Kantor Cabang',
            'Lobby',
            'Ruang Tunggu',
            'Ruang IT',
            'Ruang Finance',
        ];

        $kondisi = ['Baik', 'Rusak Ringan', 'Rusak Berat', 'Dalam Perbaikan', 'Tidak Layak'];
        $kondisiWeighted = ['Baik', 'Baik', 'Baik', 'Baik', 'Rusak Ringan', 'Rusak Ringan', 'Rusak Berat'];

        return [
            'barang_id' => Barang::factory(),
            'kode_inventaris' => strtoupper($this->faker->bothify('INV-####-??##')),
            'lokasi' => $this->faker->randomElement($lokasi),
            'kondisi' => $this->faker->randomElement($kondisiWeighted),
            'tanggal_masuk' => $this->faker->dateTimeBetween('-3 years', 'now')->format('Y-m-d'),
            'keterangan' => $this->faker->optional(0.6)->sentence(),
        ];
    }
}
