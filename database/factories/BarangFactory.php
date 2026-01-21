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
        $kategori = $this->faker->randomElement([
            'Elektronik',
            'Furniture',
            'Komputer',
            'Peralatan Kantor',
            'Kendaraan',
            'Peralatan Lab',
        ]);

        $namaBarang = [
            'Elektronik' => ['TV LED', 'AC', 'Kipas Angin', 'Speaker', 'Proyektor'],
            'Furniture' => ['Meja Kerja', 'Kursi Kantor', 'Lemari Arsip', 'Rak Buku', 'Sofa'],
            'Komputer' => ['Laptop', 'Desktop PC', 'Monitor', 'Keyboard', 'Mouse', 'Printer'],
            'Peralatan Kantor' => ['Telepon', 'Mesin Fax', 'Scanner', 'Penghancur Kertas', 'Whiteboard'],
            'Kendaraan' => ['Mobil', 'Motor', 'Sepeda', 'Truk'],
            'Peralatan Lab' => ['Mikroskop', 'Alat Ukur', 'Peralatan Kimia', 'Centrifuge'],
        ];

        $merek = [
            'Elektronik' => ['Samsung', 'LG', 'Sharp', 'Panasonic', 'Sony'],
            'Furniture' => ['IKEA', 'Olympic', 'Informa', 'Funika', 'Pro Design'],
            'Komputer' => ['Dell', 'HP', 'Lenovo', 'Asus', 'Acer', 'Apple'],
            'Peralatan Kantor' => ['Canon', 'Epson', 'Brother', 'Xerox', 'Panasonic'],
            'Kendaraan' => ['Toyota', 'Honda', 'Yamaha', 'Suzuki', 'Mitsubishi'],
            'Peralatan Lab' => ['Olympus', 'Nikon', 'Thermo Fisher', 'Sartorius'],
        ];

        $nama = $this->faker->randomElement($namaBarang[$kategori]);
        $brand = $this->faker->randomElement($merek[$kategori]);

        return [
            'nama_barang' => $nama,
            'kategori' => $kategori,
            'merek' => $brand,
            'tipe' => $brand . ' ' . $this->faker->bothify('??-####'),
            'spesifikasi' => $this->faker->sentence(10),
        ];
    }
}
