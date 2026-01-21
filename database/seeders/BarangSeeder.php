<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat 30 data barang dummy
        Barang::factory()->count(30)->create();

        // Atau bisa buat data manual jika ingin
        // Barang::create([
        //     'nama_barang' => 'Laptop Dell',
        //     'kategori' => 'Komputer',
        //     'merek' => 'Dell',
        //     'tipe' => 'Latitude 5420',
        //     'spesifikasi' => 'Intel Core i5, 8GB RAM, 256GB SSD',
        // ]);
    }
}
