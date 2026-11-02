<?php

namespace Database\Seeders;

use App\Models\KibCategory;
use Illuminate\Database\Seeder;

class KibCategorySeeder extends Seeder
{
    public function run(): void
    {
        $kibs = [
            ['kode' => 'A', 'nama' => 'Tanah'],
            ['kode' => 'B', 'nama' => 'Peralatan dan Mesin'],
            ['kode' => 'C', 'nama' => 'Gedung dan Bangunan'],
            ['kode' => 'D', 'nama' => 'Jalan, Irigasi, dan Jaringan'],
            ['kode' => 'E', 'nama' => 'Aset Tetap Lainnya'],
            ['kode' => 'F', 'nama' => 'Konstruksi Dalam Pengerjaan'],
        ];

        foreach ($kibs as $kib) {
            KibCategory::create($kib);
        }
    }
}