# SIAKAD

Laporan tugas 1 week 9 untuk praktikum **Sistem Informasi Akademik dengan CodeIgniter**. SIAKAD menyimpan data akademik di MariaDB dan menyediakan portal kampus serta halaman administrator untuk mengelola KRS, nilai, KHS, dan transkrip.

---

## Penjelasan Program

Administrator mengelola jurusan, program studi, dosen, mata kuliah, mahasiswa, dan tahun akademik. KRS menghubungkan mahasiswa dan mata kuliah pada satu periode. Nilai yang disimpan pada entri KRS muncul di KHS untuk periode tersebut dan di transkrip untuk seluruh periode mahasiswa.

Portal publik menampilkan identitas, informasi, dan profil kampus. Pesan yang dikirim melalui **Hubungi Kami** masuk ke halaman administrator.

### Arsitektur dan Komponen Utama

| Berkas | Fungsi |
| --- | --- |
| `application/controllers/Kampus.php` | Beranda, formulir kontak, login, dan logout |
| `application/controllers/Admin.php` | Dashboard, pengelolaan data, KRS, nilai, hasil studi, dan balasan pesan |
| `application/models/Akademik.php` | Operasi database dan pembacaan data studi dengan JOIN |
| `application/config/modul.php` | Kolom, tipe input, relasi, dan aturan validasi setiap modul |
| `application/views/` | Tampilan portal dan administrator dengan SB Admin 2 |
| `database.sql`, `demo.sql` | Skema MariaDB dan data awal untuk praktikum |

### Pemenuhan Cakupan Tutorial

| Materi | Implementasi |
| --- | --- |
| Login dan dashboard | Akses admin aktif, ringkasan data, pengelolaan level dan blokir akun |
| Data akademik | Tambah, detail, ubah, dan hapus data master |
| KRS | Filter NIM dan tahun akademik, tambah, ubah, dan hapus mata kuliah |
| Input nilai, KHS, dan transkrip | Simpan nilai, lihat IPS per periode dan IPK kumulatif |
| Portal dan kontak | Edit konten kampus, simpan pesan pengunjung, dan balas lewat SMTP |

Implementasi mengacu pada [playlist Framework Indonesia](https://www.youtube.com/playlist?list=PLce3Eyp7oY9_hXzGACf988F1ojvQlYmB0). Inventaris episode dan timestamp ada di [catatan kebutuhan](docs/requirements.md). Rubrik dan format pengumpulan dosen belum terkonfirmasi.

### Logika Perhitungan Nilai

Nilai A, B, C, D, dan E berbobot 4, 3, 2, 1, dan 0. IPS dan IPK dihitung dari jumlah bobot × SKS dibagi jumlah SKS yang sudah dinilai. Contohnya, Pemrograman Web (3 SKS, A) dan Basis Data (2 SKS, C) menghasilkan `(3 × 4 + 2 × 2) / 5 = 3,20`.

---

## Prasyarat Sistem

- PHP 8.2 dengan `mysqli` dan MariaDB 10.4. Pengujian menggunakan XAMPP pada Windows 11.
- CodeIgniter 3.1.13 dan CSS SB Admin 2 4.1.4 sudah tersedia di proyek.
- Browser web. Tangkapan layar diambil dengan Microsoft Edge.

## Cara Menjalankan dari Awal

### 1. Menyiapkan Database

Buat database `siakad` dengan karakter `utf8mb4`, lalu impor `database.sql` dan `demo.sql` secara berurutan. Koneksi demo pada `application/config/database.php` menggunakan `127.0.0.1:3319` dan akun database `siakad_local` dengan kata sandi `SiakadLocal_8319`. Akun aplikasi memerlukan izin `SELECT`, `INSERT`, `UPDATE`, dan `DELETE` pada database tersebut.

Jika koneksi lokal berbeda, atur `PBKK_DB_HOST`, `PBKK_DB_PORT`, `PBKK_DB_USER`, `PBKK_DB_PASSWORD`, atau `SIAKAD_DB_NAME` sebelum menjalankan PHP.

### 2. Menjalankan Aplikasi

Dari folder `week9`, jalankan:

```powershell
cd siakad
& 'C:\xampp\php\php.exe' -S 127.0.0.1:8319
```

Buka [beranda](http://127.0.0.1:8319/) atau [login administrator](http://127.0.0.1:8319/index.php/kampus/login). Gunakan akun demo `admin` / `SiakadDemo2026!`. Jika alamat server diubah, sesuaikan `SIAKAD_URL`.

### 3. Membuka Data Studi

Untuk KRS dan KHS, isi NIM `20260001`, pilih periode **2026/2027 · Ganjil**, lalu klik **Tampilkan**. Transkrip hanya memerlukan NIM. Data awal memberi nilai B pada Basis Data; pada pengujian nilainya diubah menjadi C untuk memeriksa perhitungan KHS dan transkrip.

---

## Panduan Penggunaan dan Tangkapan Layar

### 1. Dashboard Administrator

Setelah login, dashboard menampilkan ringkasan mahasiswa, dosen, mata kuliah, dan program studi. Menu di sisi kiri membuka modul akademik, studi, serta pengaturan website.

![Dashboard administrator SIAKAD](images/01-dashboard.png)

### 2. Kartu Rencana Studi

Pada KRS Mahasiswa Demo, penambahan Algoritma (3 SKS) membuat daftar berisi tiga mata kuliah dengan total 8 SKS.

![KRS NIM 20260001 dengan tiga mata kuliah dan total 8 SKS](images/02-krs.png)

### 3. Input Nilai

Pilih periode dan mata kuliah **Basis Data**, ubah nilai Mahasiswa Demo menjadi C, lalu klik **Simpan Nilai**.

![Form Input Nilai setelah nilai Basis Data disimpan](images/03-input-nilai.png)

### 4. Kartu Hasil Studi

KHS menampilkan hasil studi semester Ganjil 2026/2027. Pemrograman Web bernilai A dan Basis Data bernilai C; total 5 SKS menghasilkan IPS **3,20**.

![KHS dengan IPS 3,20 pada semester Ganjil](images/04-khs.png)

### 5. Transkrip Nilai

Transkrip menampilkan periode dan nilai setiap mata kuliah. Pada data uji yang hanya berisi satu periode, IPK sama dengan IPS, yaitu **3,20**. Hasil halaman tersedia sebagai [PDF transkrip](output/Transkrip-Nilai-demo.pdf).

![Transkrip Mahasiswa Demo dengan IPK 3,20](images/05-transkrip.png)

### 6. Portal Kampus

Setelah identitas dan profil disimpan melalui administrator, beranda menampilkan nama **Kampus Demo PBKK** beserta pengumuman pengisian KRS.

![Beranda dengan identitas dan informasi Kampus Demo PBKK](images/06-portal.png)

### 7. Pesan Masuk

Pesan **Periksa Jadwal KRS** muncul di halaman administrator setelah dikirim dari portal. Saat SMTP belum dikonfigurasi, formulir balasan menampilkan bahwa email belum dikirim.

![Detail pesan masuk dan status SMTP belum dikonfigurasi](images/07-pesan-masuk.png)

### 8. Pengelolaan User

Halaman **Users** menampilkan email, level, dan status blokir. Pada tangkapan layar, `uji_status` memiliki level admin dengan kolom Blokir bernilai `Y`.

![Daftar user dengan akun uji yang diblokir](images/08-users.png)

---

## Skenario Pengujian

| Skenario | Hasil pemeriksaan |
| --- | --- |
| Login dan akses administrator | Login sah berhasil. Kata sandi salah, akun diblokir, dan level `user` ditolak |
| CRUD data | Tambah, detail, ubah, dan hapus berhasil pada delapan modul |
| KRS | Tambah dan hapus Algoritma mengubah total 5 → 8 → 5 SKS. Duplikasi ditolak. Uji ubah mata kuliah juga berhasil |
| Input nilai dan laporan studi | Nilai Basis Data berubah dari B ke C. KHS dan transkrip menampilkan 3,20 |
| Kontak dan balasan | Pesan tersimpan. Balasan diterima server SMTP loopback; pengiriman Gmail dan TLS belum diuji |
| Logout | Membuka dashboard setelah keluar mengarahkan pengguna ke login |

Rincian: [validasi](docs/validation.md), [log browser](output/uji-browser.txt), dan [log setup](docs/setup-log.md). Uji Gmail memerlukan `SIAKAD_SMTP_USER` dan `SIAKAD_SMTP_PASSWORD` untuk akun uji yang sah. Konfigurasi default menggunakan STARTTLS pada port 587.

## Struktur Direktori Proyek

```text
siakad/
  application/   Controller, model, view, dan konfigurasi
  assets/        CSS dan aset aplikasi
  docs/          PRD, sumber, setup, dan validasi
  images/        Tangkapan layar praktikum
  output/        PDF transkrip dan log uji browser
  system/        Framework CodeIgniter
  database.sql   Skema MariaDB
  demo.sql       Data dan akun demo
  index.php      Titik masuk aplikasi
  README.md      Laporan week 9
```
