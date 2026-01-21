<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Inventaris;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InventarisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil semua barang yang sudah ada
        $barangs = Barang::all();

        // Untuk setiap barang, buat 1-3 item inventaris
        foreach ($barangs as $barang) {
            $jumlahItem = rand(1, 3);

            for ($i = 0; $i < $jumlahItem; $i++) {
                Inventaris::factory()->create([
                    'barang_id' => $barang->id,
                ]);
            }
        }
    }
}
