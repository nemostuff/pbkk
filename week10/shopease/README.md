# ShopEase

Laporan tugas week 10 untuk **Praktikum 3: Routing, Controller, dan View** pada mata kuliah Web Framework. ShopEase adalah etalase toko online berbasis CodeIgniter 4. Pengunjung dapat menelusuri katalog, mencari produk, dan memeriksa harga serta stok.

---

## Penjelasan Program

Beranda menampilkan dua promosi demo, enam kategori, Produk Terbaru, dan Produk Terlaris. Katalog berisi 12 produk aktif. Pengunjung dapat menyaringnya berdasarkan kategori atau nama dan mengurutkan hasil berdasarkan harga. Produk Terlaris berisi pilihan demonstrasi karena belum ada catatan penjualan.

Halaman Tentang Kami menjelaskan tujuan aplikasi. Halaman Kontak menyediakan informasi contoh dan formulir yang divalidasi di browser dan server. Formulir tidak mengirim atau menyimpan pesan. Akun, keranjang, checkout, pembayaran, pengiriman, dan panel admin belum tersedia.

### Arsitektur dan Komponen Utama

| Berkas | Fungsi |
| --- | --- |
| `app/Config/Routes.php` | Memetakan metode HTTP dan URL ke controller |
| `app/Controllers/HomeController.php` | Menyiapkan data beranda serta menangani halaman Tentang Kami dan formulir Kontak |
| `app/Controllers/ProductController.php` | Memproses pencarian, filter, dan urutan katalog serta menampilkan detail produk |
| `app/Models/DemoCatalog.php` | Menyediakan kategori, produk aktif, dan pilihan terlaris demo dari satu sumber data |
| `app/Views/frontend/` | Menampilkan halaman publik dan halaman 404 |
| `app/Views/layouts/`, `app/Views/partials/` | Menyediakan layout, navbar, footer, kartu produk, dan bagian manfaat toko |

### Pemenuhan Cakupan Praktikum

| Materi | Implementasi |
| --- | --- |
| Routing | Route eksplisit dengan metode `GET` dan `POST`. Alamat produk atau kategori yang tidak ditemukan menghasilkan HTTP 404 |
| Controller | `HomeController` dan `ProductController` menyiapkan data lalu meneruskannya ke view |
| View | Layout bersama menggunakan `extend()` dan `section()`. Komponen umum dimuat dengan `include()` |
| Beranda, About, dan Contact | Tiga halaman utama dari HOL tersedia dan terhubung melalui navigasi |
| Katalog dan detail | Foto, harga Rupiah, stok, pencarian, filter kategori, dan pengurutan harga |

Implementasi berpedoman pada bagian Praktikum 3 di HOL ShopEase. Studi Kasus dan PRD ShopEase menjadi acuan untuk beranda dan katalog publik. [Sumber foto dan lisensi](public/assets/images/SOURCES.md) dicatat bersama aset.

### Alur Routing dan MVC

```text
Browser → Routes.php → Controller → DemoCatalog
                                  → View → HTML
```

Untuk permintaan `GET /categories/elektronik`, route meneruskan slug `elektronik` ke `ProductController::category`. Controller mengambil produk aktif dari `DemoCatalog`, menyaring hasil, lalu meneruskannya ke view katalog. View mengulang data produk menggunakan `foreach` dan memakai `esc()` saat menampilkan nilai dinamis.

| Metode | URL | Controller |
| --- | --- | --- |
| GET | `/` | `HomeController::index` |
| GET | `/about` | `HomeController::about` |
| GET | `/contact` | `HomeController::contact` |
| POST | `/contact` | `HomeController::checkContact` |
| GET | `/products` | `ProductController::index` |
| GET | `/products/{id}` | `ProductController::detail` |
| GET | `/categories/{slug}` | `ProductController::category` |

---

## Prasyarat Sistem

- PHP 8.2 atau lebih baru dengan ekstensi `intl` dan `mbstring`, serta Composer 2. Pengujian menggunakan PHP 8.2.12 dari XAMPP di Windows.
- CodeIgniter 4.7.6 dipasang melalui Composer. Antarmuka memakai HTML, CSS, Bootstrap 5.3.8, Bootstrap Icons, Inter, dan JavaScript.
- Browser modern. Tangkapan layar diambil dengan Chrome. Aplikasi menggunakan data demo lokal sehingga MySQL atau MariaDB tidak diperlukan.

## Cara Menjalankan dari Awal

### 1. Memasang Dependensi

Dari folder `week10`, masuk ke folder `shopease` dan jalankan:

```powershell
cd shopease
composer install
```

### 2. Menjalankan Aplikasi

Jalankan perintah berikut dari folder `shopease`:

```powershell
php spark routes
php spark serve
```

Buka [beranda](http://localhost:8080/) atau [katalog](http://localhost:8080/products). Tekan `Ctrl+C` untuk menghentikan server. Jika port 8080 tidak tersedia, salin `env` ke `.env`, atur `app.baseURL = 'http://localhost:8081/'`, lalu jalankan `php spark serve --port 8081`.

Pada komputer praktikum, konfigurasi ekstensi tambahan untuk PHP XAMPP tersedia di folder alat lokal. Jika `php` belum dikenali atau ekstensi belum aktif, jalankan ini sebelum `php spark serve`:

```powershell
$tools = "$env:LOCALAPPDATA\Temp\opencode\shopease-tools"
$env:Path = "C:\xampp\php;$env:Path"
$env:PHP_INI_SCAN_DIR = "$tools\ini"
```

Jika folder sementara tersebut sudah dihapus, gunakan instalasi PHP dan Composer yang tersedia di `PATH` dan aktifkan ekstensi yang tercantum di prasyarat.

---

## Panduan Penggunaan dan Tangkapan Layar

### 1. Beranda

Klik **Belanja Sekarang** untuk menuju Produk Terbaru atau **Lihat Katalog** untuk membuka katalog. Setiap kartu kategori membuka daftar produk sesuai kategorinya.

![Beranda desktop ShopEase dengan promosi, kategori, dan kartu produk](images/homepage-desktop.png)

### 2. Katalog Produk

Isi nama produk, pilih kategori atau urutan harga, lalu klik **Terapkan**. Contohnya, kategori Elektronik dengan urutan **Harga terendah** menampilkan Wireless Headphone, Keyboard Mekanik, lalu Smart Watch.

![Katalog produk dengan kolom pencarian, filter kategori, dan pilihan urutan](images/catalog.png)

### 3. Detail Produk

Klik **Detail** pada Wireless Headphone untuk melihat deskripsi, harga **Rp299.000**, dan stok **20 unit**. Produk contoh lain dari HOL adalah Sneakers Casual (**Rp350.000**, 15 unit) dan Smart Watch (**Rp450.000**, 10 unit).

![Detail Wireless Headphone dengan harga Rp299.000 dan stok 20 unit](images/product-detail.png)

### 4. Tentang Kami

Buka menu **Tentang Kami** untuk melihat tujuan praktikum dan manfaat toko yang direncanakan. Tombol **Jelajahi Katalog** kembali ke daftar produk.

![Halaman Tentang Kami dan tujuan aplikasi ShopEase](images/about.png)

### 5. Kontak

Isi nama, email, subjek, dan pesan dengan data contoh. Tombol **Periksa Isian** menjalankan validasi. Isian yang valid menghasilkan keterangan bahwa pesan tidak dikirim atau disimpan.

![Formulir Kontak ShopEase dengan keterangan demonstrasi](images/contact.png)

### 6. Tampilan pada Layar Ponsel

Pada lebar 375 piksel, tombol **Menu** membuka navigasi. Kartu produk tampil dalam dua kolom tanpa gulir horizontal.

![Beranda ShopEase pada layar ponsel dengan tombol Menu](images/homepage-mobile.png)

### 7. Daftar Route

Perintah `php spark routes` menampilkan enam route `GET` dan satu route `POST`. Route `POST /contact` memakai filter CSRF.

![Keluaran php spark routes untuk tujuh route ShopEase](images/routes.png)

---

## Skenario Pengujian

| Skenario | Hasil pemeriksaan |
| --- | --- |
| Sintaks PHP dan route | 71 berkas PHP lulus `php -l`, dan tujuh route terdaftar |
| Tes bawaan CodeIgniter | Lima tes lulus dengan enam asersi |
| Katalog dan detail | Pencarian tanpa membedakan huruf besar dan kecil, enam filter kategori, kedua urutan harga, dan kondisi hasil kosong berfungsi. Harga serta stok ketiga produk HOL sesuai |
| Navigasi dan promo | Tautan beranda mengarah ke halaman atau bagian yang tersedia. Tombol Masuk, Daftar, dan Keranjang menampilkan keterangan fitur belum tersedia |
| Formulir Kontak | Browser menolak isian wajib yang kosong dan email yang salah format. Server mengembalikan HTTP 422 untuk pesan yang hanya berisi spasi. Isian valid dapat diperiksa tanpa pengiriman |
| Produk dan kategori tidak valid | ID yang tidak ada, produk nonaktif, ID nonnumerik, dan slug kategori yang salah menghasilkan HTTP 404 |
| Tampilan responsif | Beranda, Katalog, Detail, Tentang Kami, dan Kontak diuji di Chrome pada 375, 768, 1024, dan 1440 piksel tanpa gambar rusak atau gulir horizontal. Beranda juga diperiksa di Firefox |

Jalankan ulang tes bawaan dengan `php vendor/bin/phpunit --no-coverage` (aktifkan `sqlite3` untuk contoh tes database). Untuk mengulang pengujian browser, jalankan `node tests/browser-smoke.cjs` saat server aktif, dengan Chrome dan `playwright-core` tersedia. Jika Playwright terpasang di luar proyek, arahkan `NODE_PATH` ke folder `node_modules` yang memuat paket tersebut.

## Struktur Direktori Proyek

```text
shopease/
  app/             Route, controller, data demo, dan view
  images/          Tangkapan layar praktikum dan keluaran route
  public/assets/   CSS, JavaScript, foto produk, banner, ikon, dan font
  tests/           Tes bawaan CodeIgniter dan uji browser
  writable/        Berkas yang ditulis oleh CodeIgniter
  composer.json    Daftar dependensi PHP
  spark            Perintah CLI CodeIgniter
  README.md        Laporan week 10
```
