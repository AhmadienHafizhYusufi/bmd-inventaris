
# Inventaris BMD

Sistem inventaris Barang Milik Daerah (BMD) sederhana untuk pencatatan aset
per Kartu Inventaris Barang (KIB A–F), mutasi aset antar unit kerja,
label QR, dan laporan Excel/PDF.

> 🚧 Dalam pengembangan. Progress bisa dilihat di commit history.

## Rencana Fitur

- [X] Autentikasi (login, register)
- [ ] Master data: Unit Kerja, Kategori KIB A–F
- [ ] CRUD aset per KIB, dengan filter dan pencarian
- [ ] Role Admin dan Operator Unit
- [ ] Mutasi aset antar unit, dengan riwayat dan nomor Berita Acara
- [ ] Label QR untuk setiap aset
- [ ] Export laporan ke Excel dan PDF

## Tech Stack

- PHP 8.5, Laravel 13
- Livewire 4, Flux UI, Tailwind CSS 4
- MySQL (development awal memakai SQLite)
- Pest untuk testing
- Laravel Boost untuk pengembangan dengan bantuan AI

## Menjalankan di Lokal

Syarat: PHP 8.3+, Composer, Node.js

1. Clone repo, lalu install dependency:
   `composer install && npm install`
2. Salin `.env.example` menjadi `.env`, lalu atur koneksi database
3. Generate key dan jalankan migration:
   `php artisan key:generate && php artisan migrate`
4. Jalankan server development:
   `composer run dev`
5. Buka `http://localhost:8000`
