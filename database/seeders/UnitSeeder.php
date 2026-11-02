<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['kode_unit' => 'SEK', 'nama_unit' => 'Sekretariat'],
            ['kode_unit' => 'PNT', 'nama_unit' => 'Bidang Penatausahaan Aset'],
            ['kode_unit' => 'PMF', 'nama_unit' => 'Bidang Pemanfaatan Aset'],
            ['kode_unit' => 'PGM', 'nama_unit' => 'Bidang Pengamanan Aset'],
            ['kode_unit' => 'UPT', 'nama_unit' => 'UPT Pengelolaan Aset Wilayah'],
        ];

        foreach ($units as $unit) {
            Unit::create($unit);
        }
    }
}