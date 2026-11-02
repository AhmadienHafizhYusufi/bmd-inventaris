<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\KibCategory;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class AssetSeeder extends Seeder
{
    public function run(): void
    {
        $units = Unit::all();
        $jumlah = ['A' => 5, 'B' => 20, 'C' => 8, 'D' => 5, 'E' => 7, 'F' => 5]; // total 50

        foreach (KibCategory::all() as $kib) {
            Asset::factory()
                ->count($jumlah[$kib->kode])
                ->forKib($kib)
                ->state(fn () => ['unit_id' => $units->random()->id])
                ->create();
        }
    }
}