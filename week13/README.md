# Halaman Web Pertama dengan Laravel

Laporan tugas week 13 untuk praktikum **Membuat Halaman Web Pertama dengan Laravel** pada mata kuliah Web Framework. Project ini membuat dua halaman sederhana berdasarkan rancangan materi dosen: `/halo` yang mengembalikan teks langsung dari closure route dan `/halo-juga` yang diproses melalui Route → Controller → View Blade.

---

## Penjelasan Program

Halaman `/halo` menampilkan teks `Halo, bro` yang dikembalikan langsung oleh closure pada route. Halaman `/halo-juga` memanggil method `haloJuga()` milik `SiteController`, lalu controller mengembalikan view Blade `site.halo_juga` yang menampilkan teks `halo juga, bro` dengan judul halaman **Halo Juga**.

Halaman `/` menampilkan teks beranda sederhana beserta tautan ke `/halo` dan `/halo-juga`. Semua halaman hanya menampilkan teks polos. Database, autentikasi, formulir, dan CRUD tidak digunakan pada pertemuan ini.

### Arsitektur dan Komponen Utama

| Berkas | Fungsi |
| --- | --- |
| `routes/web.php` | Mendefinisikan route `GET` untuk `/`, `/halo`, dan `/halo-juga` |
| `app/Http/Controllers/SiteController.php` | Menerima permintaan `/halo-juga` dan mengembalikan view `site.halo_juga` |
| `resources/views/site/halo_juga.blade.php` | Template Blade untuk halaman Halo Juga |
| `resources/views/welcome.blade.php` | Template Blade untuk halaman beranda teks dan tautan |
| `tests/Feature/PageTest.php` | Pengujian otomatis untuk ketiga halaman |
| `screenshots/` | Screenshot halaman `/halo` dan `/halo-juga` dari aplikasi yang berjalan |

### Pemenuhan Cakupan Praktikum

| Materi | Implementasi |
| --- | --- |
| Route `/halo` | Closure route langsung mengembalikan teks `Halo, bro` |
| Route `/halo-juga` | Route memanggil `SiteController@haloJuga` |
| Controller | `SiteController` mengembalikan view `site.halo_juga` |
| View Blade | File `resources/views/site/halo_juga.blade.php` dirender dengan judul **Halo Juga** dan teks `halo juga, bro` |
| Route `/` | Closure route mengembalikan view `welcome` berisi tautan ke kedua halaman |
| Pengujian | Pemeriksaan route, HTTP, PHPUnit, dan screenshot dari aplikasi yang berjalan |

Implementasi mengikuti materi **Pertemuan 13 - Membuat Halaman Web Pertama dengan Laravel** yang menggunakan Laravel 12 dan PHP 8.2 atau lebih baru.

### Alur Routing, Controller, dan View

```text
GET /           → closure route → view('welcome') → halaman beranda teks
GET /halo       → closure route → teks "Halo, bro"
GET /halo-juga  → SiteController@haloJuga() → view('site.halo_juga') → HTML
```

Untuk permintaan `GET /halo-juga`, route di `routes/web.php` meneruskan permintaan ke `SiteController::haloJuga`. Method tersebut memanggil `view('site.halo_juga')`, sehingga Blade merender `resources/views/site/halo_juga.blade.php` menjadi halaman HTML dengan judul **Halo Juga**.

### Daftar Route

| Metode | URL | Handler | Konten |
| --- | --- | --- | --- |
| GET | `/` | Closure → `view('welcome')` | Teks beranda dan tautan ke `/halo` serta `/halo-juga` |
| GET | `/halo` | Closure route | Teks `Halo, bro` |
| GET | `/halo-juga` | `SiteController@haloJuga` → `view('site.halo_juga')` | Teks `halo juga, bro` dengan judul **Halo Juga** |

Semua route menggunakan metode `GET` dan tidak membutuhkan database.

---

## Prasyarat Sistem

- PHP 8.2 atau lebih baru dengan ekstensi standar Laravel: `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pcre`, `pdo`, `pdo_sqlite`, `phar`, `session`, `tokenizer`, `xml`, `xmlwriter`, dan `zip`.
- Composer 2 untuk memasang Laravel 12 dan dependensi proyek.
- Browser modern untuk membuka halaman.
- Node.js/npm dan database tidak diperlukan.

Di mesin pengerjaan digunakan PHP 8.4.23 static binary user-local (`~/.local/share/php-8.4.23/php` dengan symlink `~/.local/bin/php`), Composer 2.11.4 (`~/.local/bin/composer`), Laravel 12.78.0, dan Google Chrome 159 headless untuk mengambil screenshot.

## Cara Menjalankan dari Awal

### 1. Memasang Dependensi

Dari akar repositori:

```sh
cd week13
composer install
```

### 2. Menyiapkan Environment

Salin `.env.example` menjadi `.env` jika file tersebut belum ada, lalu buat application key:

```sh
cp .env.example .env
php artisan key:generate
```

Halaman pada pertemuan ini tidak memakai database, jadi tidak ada konfigurasi database tambahan. Jika `vendor/` dan `.env` sudah tersedia seperti pada folder ini, langkah ini dapat dilewati.

### 3. Menjalankan Aplikasi

```sh
php artisan route:list --except-vendor
php artisan serve
```

Buka [beranda](http://127.0.0.1:8000/), [halaman Halo](http://127.0.0.1:8000/halo), dan [halaman Halo Juga](http://127.0.0.1:8000/halo-juga) di browser. Biarkan terminal server tetap terbuka selama halaman diakses; tekan `Ctrl+C` untuk menghentikan server.

### 4. Menjalankan Pengujian

```sh
php artisan test
```

---

## Panduan Penggunaan dan Tangkapan Layar

### 1. Halaman Halo

Buka `/halo` atau klik tautan `/halo` dari beranda. Halaman menampilkan teks `Halo, bro` yang dikembalikan langsung oleh closure route, sesuai Langkah 1 pada materi.

![Halaman Halo menampilkan teks Halo, bro](screenshots/halo.png)

### 2. Halaman Halo Juga

Buka `/halo-juga` atau klik tautan `/halo-juga` dari beranda. Route memanggil `SiteController@haloJuga`, kemudian view Blade menampilkan teks `halo juga, bro` dengan judul **Halo Juga**, sesuai Langkah 2 pada materi.

![Halaman Halo Juga menampilkan teks halo juga, bro](screenshots/halo-juga.png)

Kedua screenshot diambil dari aplikasi yang berjalan di `http://127.0.0.1:8000` menggunakan Google Chrome headless dengan viewport 1280 x 300.

---

## Skenario Pengujian

| Pengujian | Hasil |
| --- | --- |
| Daftar route | `php artisan route:list --except-vendor` menampilkan 3 route: `/`, `/halo`, dan `/halo-juga` |
| Beranda | `GET /` menghasilkan HTTP 200 dan memuat tautan `/halo` serta `/halo-juga` |
| Halaman Halo | `GET /halo` menghasilkan HTTP 200 dengan body tepat `Halo, bro` (9 byte) |
| Halaman Halo Juga | `GET /halo-juga` menghasilkan HTTP 200 dan memuat `<title>Halo Juga</title>` serta teks `halo juga, bro` |
| Navigasi | Tautan dari beranda mengarah ke URL yang benar dan kedua halaman dapat dibuka |
| Route tidak dikenal | `GET /tidak-ada` menghasilkan HTTP 404, tidak ada HTTP 500 |
| Pengujian otomatis | `php artisan test --compact` lulus 5 tes dengan 11 asersi |
| Screenshot | `screenshots/halo.png` dan `screenshots/halo-juga.png` berhasil diambil dari aplikasi yang berjalan |

Rincian pengujian halaman terdapat di `tests/Feature/PageTest.php`, yang memeriksa isi halaman beranda, teks langsung dari route `/halo`, serta hasil render Blade untuk `/halo-juga`.

Untuk menjalankan ulang pengujian:

```sh
php artisan test
```

### Batasan

Halaman hanya menampilkan teks polos tanpa formulir atau interaksi lanjutan. Database, autentikasi, CRUD, dan fitur di luar materi Pertemuan 13 tidak disertakan. Halaman `/halo` mengembalikan teks langsung dari closure route sehingga tidak memiliki tautan; untuk kembali dari halaman tersebut gunakan tombol Back browser atau buka kembali `/`.

## Struktur Direktori Proyek

```text
week13/
├── app/
│   └── Http/
│       └── Controllers/
│           ├── Controller.php
│           └── SiteController.php
├── resources/
│   └── views/
│       ├── site/
│       │   └── halo_juga.blade.php
│       └── welcome.blade.php
├── routes/
│   ├── console.php
│   └── web.php
├── screenshots/
│   ├── halo.png
│   └── halo-juga.png
├── tests/
│   └── Feature/
│       ├── ExampleTest.php
│       └── PageTest.php
├── README.md
└── file standar Laravel lainnya (artisan, bootstrap, config, public, storage, vendor, .env)
```
