# ShopEase

Laporan tugas week 12 untuk praktikum **Product Management dengan CodeIgniter 4** pada mata kuliah Web Framework. ShopEase melanjutkan [etalase week 10](../../week10/shopease/README.md) dan [sistem autentikasi week 11](../../week11/shopease/README.md) dengan pengelolaan kategori, produk, gambar, dan stok melalui MariaDB.

---

## Penjelasan Program

Admin dan Operator dapat menambah, mengubah, dan menghapus kategori serta produk. Mereka juga dapat mencari produk, mengatur stok dan ketersediaan, serta mengelola galeri gambar. Dashboard masing-masing menampilkan ringkasan katalog dari database.

Pengunjung tetap dapat membuka beranda, menelusuri kategori, dan melihat detail produk tanpa masuk. Etalase mengambil data dari katalog yang sama dengan panel pengelolaan. Produk berstatus **Tidak Tersedia** disembunyikan dari etalase, sedangkan produk dengan stok nol tetap dapat dilihat dan diberi label **Stok Habis**.

### Arsitektur dan Komponen Utama

| Berkas | Fungsi |
| --- | --- |
| `app/Database/Migrations/`, `app/Database/Seeds/ProductSeeder.php` | Membuat tabel katalog dan mengisi kategori, produk, serta gambar contoh |
| `app/Models/CategoryModel.php`, `ProductModel.php`, `ProductImageModel.php` | Mengakses kategori, produk, dan gambar melalui Model dan Query Builder |
| `app/Controllers/Admin/` | Menangani CRUD, pencarian, filter, paginasi, inventaris, serta aksi galeri |
| `app/Libraries/ProductUploads.php` | Memvalidasi unggahan, menyimpan file dengan nama acak, dan membersihkan file gambar |
| `app/Config/Routes.php`, `app/Filters/AuthFilter.php` | Memetakan URL dan membatasi akses berdasarkan sesi dan peran |
| `app/Views/admin/`, `app/Views/operator/`, `app/Views/frontend/` | Menampilkan halaman pengelolaan, dashboard, dan etalase |
| `app/Config/Catalog.php` | Menentukan batas stok rendah, jumlah gambar per unggahan, dan ukuran halaman admin |

### Pemenuhan Cakupan Praktikum

| Materi | Implementasi |
| --- | --- |
| Database dan ERD | Tiga tabel katalog terhubung melalui foreign key. [ERD](docs/ERD.md) menjelaskan `categories 1:N products 1:N product_images`. |
| CRUD Kategori | Nama dan deskripsi dapat diperbarui. Slug unik dipertahankan setelah edit agar URL lama tetap berlaku. Kategori berisi produk tidak dapat dihapus. |
| CRUD Produk | Formulir memvalidasi kategori, harga, stok, dan status. Daftar menampilkan gambar utama, harga Rupiah, stok, dan ketersediaan. |
| Tugas 1: Pencarian Produk | Pencarian nama dapat digabung dengan filter kategori, stok, dan status. Jumlah hasil dihitung di server dan filter dipertahankan saat berganti halaman. |
| Tugas 2: Galeri Gambar | Pratinjau, unggahan beberapa gambar, pemilihan gambar utama, dan penghapusan gambar satu per satu. |
| Tugas 3: Inventaris | Stok dapat diperbarui langsung dari tabel. Stok 0 diklasifikasikan habis, 1–5 rendah, dan di atas 5 normal. Status produk diatur terpisah. |
| Tugas 4: Dashboard Produk | Admin dan Operator melihat total produk, total kategori, produk tersedia dan tidak tersedia, stok rendah dan habis, serta daftar produk terbaru dan stok rendah. |

Implementasi mengikuti delapan tahap pada [panduan praktikum Product Management ShopEase CI4](../HOL_Product_Management_ShopEase_CI4.docx.pdf). [Sumber foto produk](public/assets/images/SOURCES.md) dicatat bersama aset.

### Alur Pengelolaan Produk

```text
Formulir → AuthFilter dan CSRF → Validasi produk dan gambar → Simpan dalam transaksi
Etalase  → Query produk tersedia → Tampilkan harga, stok, dan gambar utama
Hapus    → Commit perubahan database → Bersihkan file unggahan yang terkait
```

Satu produk wajib mempunyai satu kategori dan dapat mempunyai beberapa gambar. Jika gambar utama dihapus, aplikasi memilih gambar lain yang masih tercatat. Jika galeri kosong, etalase menampilkan ikon tas sebagai gambar pengganti.

### Route dan Hak Akses

| Metode | URL | Akses |
| --- | --- | --- |
| GET | `/`, `/products`, `/products/{id}`, `/categories/{slug}`, `/about`, `/contact` | Semua peran dan tamu |
| POST | `/contact` | Semua peran dan tamu |
| GET, POST | `/register`, `/login` | Tamu; akun aktif dialihkan sesuai peran |
| POST | `/logout` | Pengguna yang sudah masuk |
| GET | `/admin` | Admin |
| GET | `/operator` | Operator |
| GET | `/admin/categories`, `/admin/categories/create`, `/admin/categories/edit/{id}` | Admin dan Operator |
| POST | `/admin/categories/store`, `/admin/categories/update/{id}`, `/admin/categories/delete/{id}` | Admin dan Operator |
| GET | `/admin/products`, `/admin/products/create`, `/admin/products/edit/{id}`, `/admin/inventory` | Admin dan Operator |
| POST | `/admin/products/store`, `/admin/products/update/{id}`, `/admin/products/delete/{id}`, `/admin/products/stock/{id}` | Admin dan Operator |
| POST | `/admin/products/{id}/images/{imageId}/primary`, `/admin/products/{id}/images/{imageId}/delete` | Admin dan Operator |

Semua permintaan POST memakai token CSRF. Tamu yang membuka panel pengelolaan diarahkan ke halaman Masuk; pelanggan menerima HTTP 403.

---

## Prasyarat Sistem

- PHP 8.2 atau lebih baru dengan ekstensi `intl`, `mbstring`, `mysqli`, `fileinfo`, dan `session`. Tes bawaan juga membutuhkan `sqlite3`.
- Composer 2 untuk memasang CodeIgniter 4.7 dan dependensi proyek.
- MySQL atau MariaDB untuk database `db_shopease`.
- Browser modern. Antarmuka memakai HTML, CSS, Bootstrap 5, Bootstrap Icons, Inter, dan JavaScript.

## Cara Menjalankan dari Awal

### 1. Memasang Dependensi

Dari akar repositori:

```sh
cd week12/shopease
composer install
```

### 2. Menyiapkan Database

Jalankan MariaDB/MySQL. Jika database belum ada, buat dengan perintah berikut:

```sql
CREATE DATABASE IF NOT EXISTS db_shopease CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

Salin `env` menjadi `.env` dan sesuaikan nama pengguna serta kata sandi database lokal.

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8082/'
database.default.hostname = 127.0.0.1
database.default.database = db_shopease
database.default.username = your_local_user
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
database.default.strictOn = true
```

```sh
php spark migrate
php spark migrate:status
php spark db:seed ProductSeeder
```

Migrasi menambahkan tabel katalog tanpa mengubah tabel `users` week 11. Seeder mengisi data contoh tanpa menimpa baris dengan slug yang sudah ada.

### 3. Menyiapkan Akun Demo

Jika database sudah berisi akun week 11, gunakan akun Admin atau Operator yang sama. Untuk database baru, jalankan `php spark db:seed DemoAccounts` dalam mode `development`. Informasi masuk disimpan secara lokal di `writable/.local/demo-accounts.txt` dan diabaikan oleh Git.

### 4. Menjalankan Aplikasi

```sh
php spark routes
php spark serve --port 8082
```

Buka [beranda](http://localhost:8082/) atau [Masuk](http://localhost:8082/login). Tekan `Ctrl+C` untuk menghentikan server, lalu ulangi perintah `serve` untuk memulai kembali. Jika memakai port lain, sesuaikan `app.baseURL` dan `--port`. Pada Windows dengan XAMPP, masukkan `C:\xampp\php` ke `PATH`.

---

## Panduan Penggunaan dan Tangkapan Layar

### 1. Beranda, Katalog, dan Detail Produk

Dari beranda, pilih kategori atau buka **Katalog**. Detail produk menampilkan harga, stok, dan galeri yang memakai gambar utama dari database.

![Beranda ShopEase week 12](images/homepage.png)
![Detail produk dengan galeri dan status stok](images/customer-product-detail.png)

### 2. Dashboard Admin dan Operator

Masuk sebagai Admin atau Operator. Dashboard menampilkan ringkasan katalog, daftar produk terbaru dan stok rendah, serta tautan ke **Produk**, **Kategori**, dan **Inventaris**.

![Dashboard Admin dengan ringkasan katalog](images/admin-dashboard.png)
![Dashboard Operator dengan ringkasan katalog](images/operator-dashboard.png)

### 3. Pengelolaan Kategori

Buka **Kategori → Tambah Kategori**, isi nama dan deskripsi, lalu simpan. Jumlah produk terlihat di daftar kategori. Jika kategori masih digunakan, penghapusan ditolak dengan pesan **Kategori masih memiliki produk.**

![Daftar kategori dan jumlah produknya](images/category-list.png)
![Pesan penolakan saat kategori masih digunakan](images/category-delete-rejected.png)

### 4. Pengelolaan Produk dan Pencarian

Buka **Produk → Tambah Produk**. Pilih kategori, isi nama, deskripsi, harga, stok dan status, lalu simpan. Gunakan **Ubah** untuk memperbarui data atau **Hapus** untuk menghapusnya setelah konfirmasi. Di daftar, gabungkan pencarian nama dengan filter kategori, stok, atau status bila diperlukan.

![Daftar produk dan kontrol pencarian](images/product-list.png)
![Formulir tambah produk](images/product-create.png)
![Hasil pencarian produk yang digabung dengan filter kategori](images/product-filter.png)

### 5. Galeri Gambar Produk

Pilih beberapa gambar JPG, PNG, atau WebP untuk melihat pratinjau sebelum menyimpan. Setiap file maksimal 2 MB, dengan batas bawaan lima file per unggahan. Pada halaman **Ubah Produk**, gunakan **Jadikan Utama** untuk memilih gambar yang tampil di kartu produk atau **Hapus** untuk menghapus gambar tertentu.

![Pratinjau tiga gambar sebelum unggah](images/image-preview.png)
![Galeri produk setelah gambar tersimpan](images/image-gallery.png)
![Perubahan gambar utama pada galeri produk](images/primary-image.png)

### 6. Inventaris

Buka **Inventaris**, masukkan stok baru di baris produk, lalu klik **Simpan**. Pilih filter **Stok Rendah** atau **Stok Habis** untuk melihat produk yang perlu diperiksa.

![Daftar inventaris dengan filter stok rendah](images/inventory-low-stock.png)
![Daftar inventaris dengan filter stok habis](images/inventory-out-of-stock.png)

### 7. Tampilan pada Layar Ponsel

Pada layar sempit, formulir filter ditampilkan bertumpuk. Geser tabel produk ke samping untuk melihat kolom stok, status, dan aksi.

![Tampilan pengelolaan produk pada ponsel](images/product-management-mobile.png)

Tangkapan layar lainnya tersedia di [`images/`](images/). Seluruh gambar dalam folder tersebut diambil dari aplikasi week 12.

---

## Skenario Pengujian

| Pengujian | Hasil |
| --- | --- |
| CRUD dan validasi | Kategori dan produk dapat dikelola; kategori yang masih digunakan serta isian produk yang tidak valid ditolak. |
| Unggahan dan galeri | JPG, PNG, dan WebP tersimpan; unggahan tidak valid ditolak; gambar utama, fallback, dan pembersihan file bekerja. |
| Pencarian dan inventaris | Filter dapat digabungkan, paginasi mempertahankan filter, dan perubahan stok tersimpan. |
| Dashboard dan hak akses | Ringkasan cocok dengan hitungan MariaDB; akses tamu, pelanggan, Admin, dan Operator mengikuti aturan peran. |
| Etalase dan regresi | Beranda, katalog dan detail memakai database; login, registrasi, logout, dan aplikasi week 11 tetap berfungsi. |

Sebanyak **44 kasus uji week 12** dan **30 kasus regresi autentikasi** lulus di Chrome dengan Playwright. Tiga migrasi katalog berhasil diterapkan. Setelah seeder dijalankan dua kali, database berisi 6 kategori, 16 produk, dan 17 gambar contoh. Lima akun yang sudah ada tetap tersimpan. PHPUnit lulus dengan 5 tes dan 7 asersi; 124 berkas PHP lolos pemeriksaan sintaks. Rincian per kasus tersedia dalam [hasil pengujian](docs/Testing.md).

Untuk menjalankan ulang pengujian, siapkan Playwright Core dan Chrome, hidupkan server serta MariaDB, lalu jalankan:

```sh
node tests/product-management-browser.cjs
php vendor/bin/phpunit --no-coverage
```

Skrip browser membaca akun demo lokal dan memakai data uji khusus untuk CRUD. Atur `SHOPEASE_TEST_CREDENTIALS`, `SHOPEASE_MYSQL`, `SHOPEASE_MYSQL_USER`, atau `SHOPEASE_URL` jika konfigurasi lokal berbeda. `SHOPEASE_WEEK11_URL` diperlukan untuk mengulang pemeriksaan kompatibilitas TC-44 terhadap aplikasi week 11 yang sedang berjalan.

### Batasan

Keranjang, pembelian, dan checkout belum tersedia. Bagian Produk Terlaris masih berlabel demonstrasi karena belum ada data penjualan. File unggahan perlu disertakan ketika mencadangkan aplikasi. Untuk server web, gunakan `public/` sebagai document root dan layani direktori unggahan sebagai gambar statis. Migrasi katalog tidak menyediakan rollback otomatis untuk menjaga data.

## Struktur Direktori Proyek

```text
shopease/
├── app/
│   ├── Config/           # Route dan pengaturan katalog
│   ├── Controllers/      # Pengelolaan, dashboard, autentikasi, dan etalase
│   ├── Database/         # Migrasi dan seeder
│   ├── Models/           # Akses data pengguna dan katalog
│   └── Views/            # Halaman dan komponen antarmuka
├── docs/                 # ERD dan hasil pengujian
├── images/               # Tangkapan layar week 12
├── public/
│   ├── assets/           # CSS, JavaScript, dan gambar demo
│   └── uploads/products/ # File unggahan produk
├── tests/                # Pengujian browser dan PHPUnit
└── README.md
```
