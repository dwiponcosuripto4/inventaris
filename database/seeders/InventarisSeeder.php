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
        // Buat 50 transaksi stock log dummy
        Inventaris::factory()->count(50)->create();
    }
}
