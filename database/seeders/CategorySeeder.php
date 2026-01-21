<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik', 'description' => 'Barang elektronik seperti komputer, printer, dll'],
            ['name' => 'Furniture', 'description' => 'Meja, kursi, lemari, dll'],
            ['name' => 'Alat Tulis', 'description' => 'Kertas, pulpen, buku, dll'],
            ['name' => 'Kendaraan', 'description' => 'Mobil, motor, sepeda, dll'],
            ['name' => 'Peralatan Kantor', 'description' => 'AC, telepon, mesin fotocopy, dll'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
