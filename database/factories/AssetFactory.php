<?php

namespace Database\Factories;

use App\Enums\KondisiAset;
use App\Models\Asset;
use App\Models\KibCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Asset>
 */
class AssetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nup' => fake()->unique()->numberBetween(1, 9999),
            'tahun_perolehan' => fake()->numberBetween(2010, 2026),
            'nilai_perolehan' => fake()->numberBetween(1, 500) * 1_000_000,
            'asal_usul' => fake()->randomElement(['Pembelian', 'Hibah', 'Transfer']),
            'kondisi' => fake()->randomElement(KondisiAset::cases()),
            'status' => 'aktif',
        ];
    }

    public function forKib(KibCategory $kib): static
    {
        return $this->state(fn () => [
            'kib_category_id' => $kib->id,
            ...$this->dataPerKib($kib->kode),
        ]);
    }

    private function dataPerKib(string $kode): array
    {
        return match ($kode) {
            'A' => [
                'kode_barang' => fake()->numerify('1.3.1.##.##'),
                'nama_barang' => fake()->randomElement(['Tanah Kantor', 'Tanah Gudang', 'Tanah Parkir']),
                'atribut' => [
                    'luas_m2' => fake()->numberBetween(100, 5000),
                    'no_sertifikat' => fake()->numerify('SHP-#####'),
                    'alamat' => fake()->streetAddress(),
                ],
            ],
            'B' => [
                'kode_barang' => fake()->numerify('1.3.2.##.##'),
                'nama_barang' => fake()->randomElement(['Laptop', 'PC Desktop', 'Printer', 'Proyektor', 'AC Split', 'Kendaraan Dinas Roda 4']),
                'atribut' => [
                    'merk' => fake()->randomElement(['Lenovo', 'HP', 'Epson', 'Daikin', 'Toyota']),
                    'no_seri' => fake()->bothify('SN-########'),
                ],
            ],
            'C' => [
                'kode_barang' => fake()->numerify('1.3.3.##.##'),
                'nama_barang' => fake()->randomElement(['Gedung Kantor', 'Gudang Arsip', 'Pos Jaga']),
                'atribut' => [
                    'luas_bangunan_m2' => fake()->numberBetween(20, 3000),
                    'jumlah_lantai' => fake()->numberBetween(1, 5),
                ],
            ],
            'D' => [
                'kode_barang' => fake()->numerify('1.3.4.##.##'),
                'nama_barang' => fake()->randomElement(['Jalan Lingkungan', 'Saluran Drainase', 'Jaringan Listrik']),
                'atribut' => ['panjang_m' => fake()->numberBetween(10, 2000)],
            ],
            'E' => [
                'kode_barang' => fake()->numerify('1.3.5.##.##'),
                'nama_barang' => fake()->randomElement(['Buku Referensi', 'Lukisan Dinding', 'Tanaman Hias']),
                'atribut' => ['jumlah' => fake()->numberBetween(1, 100)],
            ],
            'F' => [
                'kode_barang' => fake()->numerify('1.3.6.##.##'),
                'nama_barang' => fake()->randomElement(['Pembangunan Gedung Arsip', 'Renovasi Aula']),
                'atribut' => ['progres_persen' => fake()->numberBetween(10, 90)],
            ],
        };
    }
}