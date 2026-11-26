# ShopEase

Laporan tugas week 11 untuk praktikum **Authentication System dengan CodeIgniter 4** pada mata kuliah Web Framework. ShopEase adalah etalase toko online yang menambahkan registrasi pelanggan, login, logout, dan pembatasan akses berdasarkan peran. Akun pengguna disimpan di MariaDB.

---

## Penjelasan Program

Pengunjung dapat membuka beranda, mencari produk di katalog, dan melihat detail produk tanpa masuk. Di navbar, tombol **Masuk** dan **Daftar** berubah menjadi menu akun setelah pengguna berhasil masuk. Menu ini menampilkan nama pengguna, tautan dashboard sesuai peran jika tersedia, dan tombol **Keluar**.

Registrasi publik membuat akun pelanggan. Admin dan operator memiliki dashboard masing-masing untuk memeriksa identitas dan peran yang aktif. Katalog tetap memakai data demo setempat; formulir Kontak hanya memeriksa isian.

### Arsitektur dan Komponen Utama

| Berkas | Fungsi |
| --- | --- |
| `app/Database/Migrations/`, `app/Database/Seeds/` | Membuat tabel `users` dan menyediakan akun demo untuk pengujian lokal |
| `app/Models/UserModel.php` | Mencari pengguna, menyimpan akun baru, dan mengisi stempel waktu |
| `app/Controllers/AuthController.php` | Menangani registrasi, login, sesi, dan logout |
| `app/Config/Routes.php`, `app/Filters/AuthFilter.php` | Memetakan URL dan memeriksa sesi serta peran sebelum membuka dashboard |
| `app/Views/auth/`, `app/Views/admin/`, `app/Views/operator/` | Menampilkan formulir, pesan validasi, dan dashboard |
| `app/Views/layouts/`, `app/Views/partials/` | Menggunakan kembali layout etalase dan menampilkan menu akun pada navbar |

### Pemenuhan Cakupan Praktikum

| Materi | Implementasi |
| --- | --- |
| Database dan tabel | Migrasi membuat `users` di `db_shopease` dengan email unik dan peran bawaan `customer` |
| Koneksi | CodeIgniter memakai MySQLi dan membaca konfigurasi lokal dari `.env` |
| Model | `UserModel` memakai Query Builder dan mengelola `created_at` serta `updated_at` |
| Controller | `AuthController` memvalidasi formulir, mengelola kata sandi, dan memperbarui sesi |
| Routing | GET menampilkan formulir, POST memproses autentikasi, dan routing otomatis dinonaktifkan |
| View | Formulir Bootstrap 5 menggunakan layout ShopEase, token CSRF, dan pesan per kolom |
| Filter dan pengujian | `AuthFilter` memeriksa hak akses. Uji browser mencakup tamu, pelanggan, admin, dan operator |

Implementasi mengikuti tujuh tahap pada panduan **Tahapan Implementasi Authentication ShopEase CI4** dan **Hands-On Lab Authentication System CodeIgniter 4**. [Sumber foto dan lisensi katalog](public/assets/images/SOURCES.md) dicatat bersama aset.

### Alur Autentikasi

```text
Daftar → Validasi → Hash kata sandi → UserModel → MariaDB → Halaman Masuk
Masuk  → Cari email → Verifikasi hash → Regenerasi sesi → Halaman sesuai peran
Keluar → POST dengan CSRF → Hapus sesi lama → Halaman Masuk
```

Email dinormalkan sebelum disimpan atau dicari. Kata sandi disimpan dengan `password_hash(..., PASSWORD_DEFAULT)` dan diperiksa dengan `password_verify()`. Kata sandi baru minimal 8 karakter dan maksimal 72 byte agar bcrypt tidak memotongnya. Login yang gagal menampilkan pesan yang sama untuk kata sandi salah dan email tidak dikenal.

### Route dan Hak Akses

| Metode | URL | Akses |
| --- | --- | --- |
| GET | `/`, `/products`, `/products/{id}`, `/categories/{slug}`, `/about`, `/contact` | Semua peran dan tamu |
| POST | `/contact` | Semua peran dan tamu dengan token CSRF |
| GET, POST | `/register`, `/login` | Tamu; akun aktif dialihkan sesuai peran |
| POST | `/logout` | Pengguna yang sudah masuk dengan token CSRF |
| GET | `/admin` | Admin |
| GET | `/operator` | Operator |

Pelanggan diarahkan ke beranda, admin ke `/admin`, dan operator ke `/operator`. Saat dashboard diminta, `AuthFilter` mengarahkan tamu ke halaman Masuk dan mengembalikan HTTP 403 untuk pengguna dengan peran yang berbeda.

Formulir POST memakai CSRF berbasis sesi. Cookie sesi memakai `HttpOnly` dan `SameSite=Lax`. Untuk HTTPS, aktifkan `cookie.secure = true` dan `app.forceGlobalSecureRequests = true`. Pembatas login memakai cache lokal dengan kapasitas awal 5 percobaan per pasangan IP dan email serta 30 per IP, masing-masing terisi ulang dalam 60 detik.

---

## Prasyarat Sistem

- PHP 8.2 atau lebih baru dengan ekstensi `intl`, `mbstring`, `mysqli`, dan `session`, serta Composer 2. Gunakan `sqlite3` untuk tes bawaan CI4 dan `zip` untuk ekstraksi Composer.
- CodeIgniter 4.7.6 dipasang melalui Composer. Antarmuka memakai HTML, CSS, Bootstrap 5.3.8, Bootstrap Icons, Inter, dan JavaScript.
- MySQL atau MariaDB untuk akun dan browser modern. Katalog Week 10 tetap memakai data demo lokal. Pengujian memakai PHP 8.2.12 dan MariaDB 10.4.32 dari XAMPP, Composer 2.11.3, dan Chrome dengan Playwright.

## Cara Menjalankan dari Awal

### 1. Memasang Dependensi

Dari akar repositori:

```powershell
cd week11/shopease
composer install
```

### 2. Menyiapkan Database

Jalankan MySQL/MariaDB. Dari client database dengan akses yang sesuai, periksa skema yang sudah tersedia, lalu buat database jika belum ada:

```sql
CREATE DATABASE IF NOT EXISTS db_shopease CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
SHOW TABLES FROM db_shopease;
```

Salin `env` ke `.env` atau sesuaikan `.env` lokal yang sudah ada:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8081/'
database.default.hostname = 127.0.0.1
database.default.database = db_shopease
database.default.username = NAMA_USER_LOKAL
database.default.password = 'PASSWORD_LOKAL'
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Gunakan kredensial yang benar untuk server lokal. `.env` diabaikan Git. Dari `week11/shopease`, jalankan migrasi dan periksa statusnya:

```powershell
php spark migrate
php spark migrate:status
```

| Kolom | Tipe dan ketentuan |
| --- | --- |
| `id_user` | `INT`, primary key, auto-increment |
| `name`, `email` | `VARCHAR(100) NOT NULL`; `email` unik |
| `password` | `VARCHAR(255) NOT NULL`, berisi hash |
| `role` | `ENUM('customer','admin','operator') NOT NULL DEFAULT 'customer'` |
| `phone`, `address` | `VARCHAR(20)` dan `TEXT`, keduanya boleh `NULL` |
| `created_at`, `updated_at` | `DATETIME`, boleh `NULL` |

Migrasi berhasil dijalankan pada database baru. Jika tabel `users` sudah ada, periksa struktur dan relasi foreign key sebelum menyelaraskan skemanya. Migrasi berhenti jika menemukan tabel `users` yang belum diperiksa dan tidak menyediakan rollback yang menghapusnya.

### 3. Menyiapkan Akun Demo

Dalam lingkungan `development`, jalankan `php spark db:seed DemoAccounts` untuk membuat akun `customer@shopease.com`, `admin@shopease.com`, dan `operator@shopease.com`. Kata sandi yang dihasilkan tersedia di `writable/.local/demo-accounts.txt`, yang diabaikan Git. Seeder melewati email yang sudah terdaftar dan menolak menimpa file kredensial.

### 4. Menjalankan Aplikasi

```powershell
php spark routes
php spark serve --host localhost --port 8081
```

Buka [beranda](http://localhost:8081/), [Masuk](http://localhost:8081/login), atau [Daftar](http://localhost:8081/register). Tekan `Ctrl+C` untuk menghentikan server; jalankan kembali perintah `serve` untuk memulai ulang. Jika memakai port lain, sesuaikan `app.baseURL` dan `--port`.

Pada komputer praktikum, konfigurasi ekstensi tambahan untuk PHP XAMPP tersedia di folder alat lokal. Jika `php` belum dikenali atau ekstensi belum aktif, jalankan ini sebelum `php spark serve`:

```powershell
$tools = "$env:LOCALAPPDATA\Temp\opencode\shopease-tools"
$env:Path = "C:\xampp\php;$tools;$env:Path"
$env:PHP_INI_SCAN_DIR = "$tools\ini"
```

Jika perintah `composer` belum tersedia di PowerShell, gunakan `php "$tools\composer.phar" install`.

Jika folder sementara tersebut sudah dihapus, gunakan instalasi PHP dan Composer yang tersedia di `PATH` dan aktifkan ekstensi yang tercantum di prasyarat.

---

## Panduan Penggunaan dan Tangkapan Layar

### 1. Beranda Pengunjung

Pengunjung dapat melihat promosi dan kategori. Tombol **Masuk** dan **Daftar** di navbar membuka halaman akun.

![Beranda ShopEase dengan tombol Masuk dan Daftar](images/homepage-guest.png)

### 2. Registrasi Pelanggan

Klik **Daftar**, lalu isi nama lengkap, email, kata sandi, dan konfirmasi kata sandi. Nomor telepon dan alamat bersifat opsional. Jika ada kesalahan, pesan muncul di bawah kolom terkait. Setelah registrasi berhasil, aplikasi membuka halaman Masuk.

![Formulir registrasi pelanggan](images/register.png)
![Pesan validasi saat konfirmasi kata sandi berbeda](images/registration-validation.png)
![Pesan registrasi berhasil di halaman Masuk](images/registration-success.png)

### 3. Login

Isi email dan kata sandi, lalu klik **Masuk**. Tombol **Tampilkan** membantu memeriksa kata sandi sebelum dikirim. Jika autentikasi gagal, aplikasi menampilkan pesan **Email atau password salah.**

![Formulir Masuk ShopEase](images/login.png)
![Pesan login gagal](images/login-failed.png)

### 4. Menu Akun Pelanggan

Pelanggan yang berhasil masuk kembali ke beranda. Klik nama pengguna di navbar untuk membuka menu akun dan tombol **Keluar**.

![Beranda pelanggan dengan menu akun terbuka](images/homepage-authenticated.png)

### 5. Dashboard Admin dan Operator

Admin masuk ke `/admin`, sedangkan operator masuk ke `/operator`. Tiap dashboard menampilkan nama dan peran akun. Pengguna yang membuka dashboard di luar perannya mendapat pesan **Akses ditolak**.

![Dashboard untuk Admin Demo](images/admin-dashboard.png)
![Dashboard untuk Operator Demo](images/operator-dashboard.png)
![Halaman akses ditolak dengan status HTTP 403](images/unauthorized-access.png)

### 6. Logout

Klik **Keluar** dari menu akun atau dashboard. Aplikasi mengakhiri sesi aktif, lalu membuka halaman Masuk dengan pesan konfirmasi.

![Pesan berhasil logout di halaman Masuk](images/logout-success.png)

### 7. Tampilan pada Layar Ponsel

Pada lebar 375 piksel, formulir Masuk dan Daftar tersusun dalam satu kolom tanpa gulir horizontal. Navigasi tersedia melalui tombol **Menu**.

![Formulir Masuk pada lebar 375 piksel](images/login-mobile.png)
![Formulir Daftar pada lebar 375 piksel](images/register-mobile.png)

### 8. Pemeriksaan Database dan Route

Pemeriksaan terhadap tiga akun demo dan satu akun registrasi uji menunjukkan hash bcrypt yang dapat diverifikasi serta stempel waktu yang terisi. Keluaran `php spark routes` menampilkan 14 route, termasuk filter `auth:admin`, `auth:operator`, dan CSRF.

![Hasil verifikasi hash pada empat akun uji tanpa menampilkan nilai hash atau kata sandi](images/database-users.png)
![Keluaran php spark routes untuk ShopEase week 11](images/routes.png)

---

## Skenario Pengujian

Jalankan `php vendor/bin/phpunit --no-coverage` untuk tes bawaan. Dengan server aktif, Chrome dan `playwright-core` tersedia, jalankan `node tests/auth-browser.cjs` dan `node tests/browser-smoke.cjs`. Atur `NODE_PATH` ke `node_modules` alat lokal bila Playwright dipasang di luar proyek, dan `SHOPEASE_URL` bila memakai alamat lain. Tes autentikasi membutuhkan akun demo dan menambahkan satu pelanggan uji dengan email acak `@example.test` per eksekusi.

| Kasus | Hasil pengujian |
| --- | --- |
| TC-01–06 | Registrasi valid tersimpan; email duplikat dan tidak valid, password terlalu pendek, konfirmasi salah, dan isian wajib kosong ditolak. Input aman tetap tampil; password kosong. |
| TC-07–11 | Customer ke beranda, admin ke `/admin`, operator ke `/operator`. Password salah dan email tidak dikenal menghasilkan pesan yang sama. |
| TC-12–17 | Tamu dialihkan ke login. Customer ditolak dari kedua dashboard; admin dan operator ditolak dari dashboard peran lain (403). |
| TC-18–20 | Logout menampilkan pesan sukses, sesi lama tidak dapat dipakai untuk membuka dashboard, dan POST tanpa CSRF mendapat 403. |
| TC-21–22 | Kiriman `role=admin` tetap menghasilkan customer. MariaDB menyimpan hash yang terverifikasi dan stempel waktu untuk akun uji. |
| TC-23–24 | Kedua formulir muat tanpa gulir horizontal pada 320, 375, 480, 768, 1024, 1120, dan 1440 px. Tombol tampil/sembunyi bekerja. |
| TC-25–27 | Beranda, katalog, pencarian, kategori, detail, dan Kontak lulus uji regresi. Menu akun menampilkan nama, tautan yang sesuai, dan logout. |
| TC-28–30 | Percobaan login keenam dalam waktu singkat dibatasi (429). ID sesi berganti setelah login. `GET /logout` mendapat 404 dan tidak mengakhiri sesi. |

Seluruh 30 kasus uji lulus. Selain itu, 96 berkas PHP lolos pemeriksaan sintaks, migrasi tercatat di database, dan PHPUnit lulus dengan 5 tes dan 7 asersi. Bukti pengujian tersedia di [`images/`](images/).

### Batasan

Dashboard hanya menampilkan identitas dan peran. Perubahan peran berlaku setelah pengguna masuk kembali. Sesi dan pembatas login menggunakan penyimpanan lokal untuk satu server praktikum. Pengujian memakai akun database XAMPP yang tersedia setelah MariaDB melaporkan galat Aria saat pembuatan akun database terpisah.

## Struktur Direktori Proyek

```text
shopease/
  app/             Route, controller, filter, model, migrasi, seeder, dan view
  images/          Tangkapan layar praktikum week 11
  public/assets/   CSS, JavaScript, foto produk, banner, ikon, dan font
  tests/           Tes bawaan CodeIgniter dan uji browser
  writable/        Berkas yang ditulis oleh CodeIgniter
  composer.json    Daftar dependensi PHP
  spark            Perintah CLI CodeIgniter
  README.md        Laporan week 11
```
