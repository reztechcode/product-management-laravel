# Laravel 12 Product Management

Project ini merupakan studi kasus pada mata kuliah **Web Framework** yang menggunakan **Laravel 12** sebagai framework utama.

Aplikasi ini dikembangkan sebagai media pembelajaran untuk memahami pengembangan aplikasi web berbasis framework, dengan fokus pada manajemen data produk, upload file (gambar), dan visualisasi data menggunakan Chart.js.

---

## Deskripsi Studi Kasus

Studi kasus ini mensimulasikan sistem sederhana untuk **manajemen produk**, yang mencakup pengelolaan data produk dan penyajian informasi dalam bentuk grafik.

Project ini dirancang secara bertahap mengikuti alur pembelajaran pada mata kuliah Web Framework.

---

## Fitur yang Telah Diimplementasikan

- Manajemen data produk (Create, Read, Update, Delete)
- Upload gambar produk
- Validasi input menggunakan Laravel Validator
- Penyimpanan file menggunakan Laravel Storage
- Visualisasi data produk menggunakan Chart.js
- Struktur MVC (Model, View, Controller)
- Database migration dan seeding
- Blade Template Engine

---

## Fitur yang Akan Dipelajari (Tahap Lanjutan)

- Autentikasi pengguna (login dan logout)
- Pembatasan akses halaman (middleware)
- Manajemen role pengguna (opsional)
- Dashboard admin

Fitur-fitur ini akan dibahas pada pertemuan lanjutan atau pengembangan selanjutnya.

---

## Teknologi yang Digunakan

- PHP 8.2+
- Laravel Framework 12
- MySQL / MariaDB
- Blade Template Engine
- Chart.js
- Composer

---

## Struktur Database

### Tabel `products`
- id
- name
- description
- price
- stock
- image
- created_at
- updated_at

---

## Visualisasi Data

Aplikasi menampilkan grafik menggunakan **Chart.js** untuk membantu memahami proses pengambilan dan pengolahan data dari database ke dalam bentuk visual.

Contoh grafik:
- Grafik jumlah produk
- Grafik stok produk

---

## Cara Instalasi

1. Clone repository
   ```bash
   git clone https://github.com/username/laravel12-product-management.git

2. Masuk ke direktori project

   ```bash
   cd laravel12-product-management
   ```

3. Install dependency

   ```bash
   composer install
   ```

4. Copy file environment

   ```bash
   cp .env.example .env
   ```

5. Generate application key

   ```bash
   php artisan key:generate
   ```

6. Konfigurasi database pada file `.env`

7. Jalankan migration

   ```bash
   php artisan migrate
   ```

8. Buat symbolic link untuk storage

   ```bash
   php artisan storage:link
   ```

9. Jalankan server

   ```bash
   php artisan serve
   ```

---

## Tujuan Pembelajaran

* Memahami konsep dasar Laravel Framework
* Mengimplementasikan CRUD menggunakan Laravel
* Menerapkan upload file dan pengelolaan storage
* Menampilkan data dalam bentuk grafik menggunakan Chart.js
* Memahami alur kerja MVC
* Mempersiapkan implementasi autentikasi pada tahap lanjutan

---