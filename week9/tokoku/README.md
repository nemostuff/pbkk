# TokoKu

Laporan tugas 2 week 9 untuk praktikum **Toko Online dengan CodeIgniter**. Pembeli dapat melihat katalog, memasukkan barang ke keranjang, dan membuat pesanan. Administrator mengelola data produk serta melihat invoice penjualan yang tersimpan di MariaDB.

---

## Penjelasan Program

Katalog menampilkan foto, kategori, harga, dan stok produk. Keranjang menyimpan pilihan barang pada sesi browser. Pembeli harus masuk untuk menyelesaikan checkout. Setelah pesanan tersimpan, stok berkurang sesuai jumlah yang dipesan dan keranjang dikosongkan.

Formulir pembayaran mencatat penerima, alamat, nomor telepon, ekspedisi, dan pilihan bank. Alur ini merupakan simulasi; status pembayaran pada invoice tetap **belum diverifikasi**.

### Arsitektur dan Komponen Utama

| Berkas | Fungsi |
| --- | --- |
| `application/controllers/Toko.php` | Katalog, kategori, detail produk, keranjang, dan checkout |
| `application/controllers/Akun.php` | Registrasi, login, dan logout |
| `application/controllers/Admin.php` | Dashboard, pengelolaan produk, serta daftar dan detail invoice |
| `application/models/Etalase.php` | Pembacaan produk, transaksi pesanan, perubahan stok, dan query invoice |
| `database.sql`, `demo.sql` | Skema dan katalog awal, kategori, serta akun admin demo |

### Pemenuhan Cakupan Tutorial

| Materi | Implementasi |
| --- | --- |
| Katalog dan kategori | Daftar produk bergambar, penyaringan kategori, dan halaman detail |
| Halaman administrator | Dashboard serta tambah, ubah, dan hapus produk |
| Keranjang | Tambah barang, ubah jumlah, hapus barang, dan kosongkan keranjang |
| Pembayaran dan invoice | Formulir checkout demo, konfirmasi pembeli, serta daftar dan detail invoice admin |
| Stok | Validasi kuantitas dan pengurangan stok saat pesanan tersimpan |
| Akun | Registrasi pembeli, login, pembatasan akses admin, dan logout |

Implementasi mengacu pada [playlist Framework Indonesia](https://www.youtube.com/playlist?list=PLce3Eyp7oY98Kfzlhi25W1fEhcd36SXCY). Episode 21 menyediakan empat foto produk dan dua banner yang dipakai pada katalog. Inventaris episode, timestamp, dan tautan aset ada di [catatan kebutuhan](docs/requirements.md). Rubrik dan format pengumpulan dosen belum terkonfirmasi.

### Logika Checkout dan Stok

```text
Katalog → Keranjang → Login pembeli → Formulir pembayaran
  → Validasi harga dan stok
  → Transaksi MariaDB: simpan invoice dan rincian, kurangi stok
  → Kosongkan keranjang → Tampilkan konfirmasi pesanan
```

Aplikasi memeriksa ulang harga dan stok saat checkout. Jika harga berubah atau stok tidak mencukupi, pesanan ditolak sebelum invoice tersimpan. Detail pesanan menyimpan nama, harga, dan jumlah pada saat checkout agar isi invoice tetap sama ketika produk diubah.

---

## Prasyarat Sistem

- PHP 8.2 dengan `mysqli` dan MariaDB 10.4. Pengujian menggunakan XAMPP pada Windows 11.
- CodeIgniter 3.1.13 dan CSS SB Admin 2 4.1.4 sudah tersedia di proyek.
- Browser web. Tangkapan layar diambil dengan Microsoft Edge.

## Cara Menjalankan dari Awal

### 1. Menyiapkan Database

Buat database `tokoku` dengan karakter `utf8mb4`, lalu impor `database.sql` dan `demo.sql` secara berurutan. Koneksi demo pada `application/config/database.php` memakai `127.0.0.1:3319` dan akun database `tokoku_local` dengan kata sandi `TokokuLocal_8320`. Berikan hak `SELECT`, `INSERT`, `UPDATE`, dan `DELETE` pada database tersebut.

Jika koneksi lokal berbeda, atur `PBKK_DB_HOST`, `PBKK_DB_PORT`, `PBKK_DB_USER`, `PBKK_DB_PASSWORD`, atau `TOKOKU_DB_NAME` sebelum menjalankan PHP.

### 2. Menjalankan Aplikasi

Dari folder `week9`, jalankan:

```powershell
cd tokoku
& 'C:\xampp\php\php.exe' -S 127.0.0.1:8320
```

Buka [katalog](http://127.0.0.1:8320/). Untuk mengelola produk dan invoice, [masuk](http://127.0.0.1:8320/index.php/akun/login) memakai `admin` / `TokokuDemo2026!`. Untuk checkout, gunakan akun pembeli yang dibuat dari **Daftar Akun**. Jika alamat server diubah, sesuaikan `TOKOKU_URL`.

---

## Panduan Penggunaan dan Tangkapan Layar

### 1. Katalog Produk

Katalog awal menampilkan Sepatu Olahraga, Kamera Digital, Ponsel Pintar, dan Laptop. Menu kategori menyaring produk, sedangkan tombol di bawah banner mengganti ilustrasi.

![Katalog awal dengan empat produk, harga, dan stok](images/01-katalog.png)

### 2. Detail Produk

Klik **Detail** pada Sepatu Olahraga untuk melihat foto, keterangan, stok, dan harga **Rp325.000** per unit.

![Detail Sepatu Olahraga](images/02-detail-produk.png)

### 3. Detail Keranjang Belanja

Tambahkan Sepatu Olahraga, ubah jumlah menjadi **2**, lalu klik **Ubah**. Subtotal dan total menjadi **Rp650.000**.

![Keranjang dua Sepatu Olahraga dengan total Rp650.000](images/03-keranjang.png)

### 4. Formulir Pembayaran

Klik **Lanjut ke Pembayaran**. Setelah masuk sebagai pembeli, isi nama penerima, alamat, telepon, ekspedisi, dan metode pembayaran.

![Formulir pembayaran demo dan ringkasan pesanan](images/04-pembayaran.png)

### 5. Konfirmasi Pesanan

Setelah **Buat Pesanan** diklik, pembeli melihat `INV-00001` untuk dua unit dengan total **Rp650.000**. Penghitung keranjang kembali ke 0.

![Pesanan tercatat dengan nomor INV-00001](images/05-pesanan.png)

### 6. Data Produk Administrator

Administrator dapat menambah, melihat detail, atau mengubah produk. Pada uji ini, **Produk Uji Diubah** tersimpan dengan stok 0. Stok Sepatu Olahraga tercatat 10 setelah pesanan demo.

![Data Produk setelah stok produk uji diubah menjadi nol](images/06-admin-produk.png)

### 7. Daftar Invoice Penjualan

Menu **Invoice Penjualan** menampilkan `INV-00001` untuk Pembeli Demo. Klik **Detail Invoice** untuk membuka rincian.

![Daftar invoice administrator dengan satu pesanan demo](images/07-daftar-invoice.png)

### 8. Detail Invoice Penjualan

Rincian menyimpan pilihan JNE dan BCA serta baris pesanan dua Sepatu Olahraga. Hasil cetak tersedia sebagai [PDF invoice](output/Invoice-Penjualan-demo.pdf).

![Detail invoice penjualan dengan total Rp650.000](images/08-detail-invoice.png)

### 9. Tampilan pada Layar Ponsel

Pada lebar 390 piksel, menu dan kartu katalog menyesuaikan lebar layar tanpa scroll horizontal.

![Katalog TokoKu pada viewport ponsel 390 piksel](images/09-katalog-ponsel.png)

---

## Skenario Pengujian

| Skenario | Hasil pemeriksaan |
| --- | --- |
| Katalog dan detail | Kedua banner dan keempat foto termuat. Filter kategori berisi dan kosong berfungsi |
| Keranjang | Tambah, ubah jumlah, hapus satu barang, dan kosongkan keranjang berhasil |
| Akun | Registrasi dan login berhasil. Konfirmasi kata sandi yang berbeda serta login salah ditolak |
| Checkout dan stok | Dua unit menghasilkan invoice Rp650.000. Database menyimpan pesanan dan stok berubah dari 12 menjadi 10 |
| Harga atau stok berubah | Checkout lama ditolak tanpa membuat invoice atau mengurangi stok |
| Produk administrator | Tambah dengan JPG, ubah, status stok habis, dan hapus berhasil |
| Pembatasan akses | Pembeli tidak dapat membuka halaman admin. Invoice pembeli tidak dapat dibuka setelah logout |

Pada impor bersih, stok Sepatu Olahraga dimulai dari 12 dan belum ada invoice. Rincian hasil tersedia di [validasi](docs/validation.md), [log browser](output/uji-browser.txt), dan [log setup](docs/setup-log.md).

## Struktur Direktori Proyek

```text
tokoku/
  application/   Controller, model, view, dan konfigurasi
  assets/        CSS, foto produk, dan banner
  docs/          PRD, sumber, setup, dan validasi
  images/        Tangkapan layar praktikum
  output/        PDF invoice dan log uji browser
  system/        Framework CodeIgniter
  database.sql   Skema MariaDB
  demo.sql       Katalog awal dan akun admin demo
  index.php      Titik masuk aplikasi
  README.md      Laporan week 9
```
