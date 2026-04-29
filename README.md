# Tolong.in - CRUD Layanan Laravel

## Deskripsi Aplikasi

Tolong.in adalah aplikasi layanan jasa yang menyediakan fitur untuk membantu pengguna mencari dan memesan layanan seperti cleaning dan laundry.

Pada project ini, salah satu fitur dari project UTS diimplementasikan menggunakan Laravel, yaitu fitur CRUD Layanan. Fitur ini digunakan untuk mengelola data layanan yang tersedia di aplikasi.

## Fitur

Fitur yang dibuat pada project ini adalah CRUD Layanan, yaitu:

- Menampilkan daftar layanan
- Menambahkan data layanan baru
- Mengedit data layanan
- Menghapus data layanan

## Tech Stack

Teknologi yang digunakan:

- Laravel
- PHP
- MySQL
- Blade Template
- HTML
- CSS

## Struktur Implementasi

Fitur CRUD Layanan dibuat menggunakan:

- Migration untuk membuat tabel `layanans`
- Model `Layanan` untuk menghubungkan data dengan database
- Controller `LayananController` untuk proses CRUD
- Route resource pada `web.php`
- View Blade untuk halaman daftar, tambah, dan edit layanan
