<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            ['name' => 'Gudang A', 'description' => 'Gudang utama lantai 1'],
            ['name' => 'Gudang B', 'description' => 'Gudang cadangan lantai 2'],
            ['name' => 'Ruang Server', 'description' => 'Ruang khusus untuk server dan perangkat IT'],
            ['name' => 'Kantor Pusat', 'description' => 'Kantor pusat Jakarta'],
            ['name' => 'Cabang Bandung', 'description' => 'Kantor cabang Bandung'],
        ];

        foreach ($locations as $location) {
            Location::create($location);
        }
    }
}
