# Tugas 2: Toko Online dengan CodeIgniter

Sumber utama: [playlist Framework Indonesia](https://www.youtube.com/playlist?list=PLce3Eyp7oY98Kfzlhi25W1fEhcd36SXCY). Seluruh 16 video diinventaris dan deskripsinya dibaca. Sampel visual berasal dari storyboard YouTube; halaman yang diperiksa tidak menampilkan caption atau panel transkrip. Timestamp menunjukkan sampel visual, bukan waktu instruksi pengumpulan.

| Episode | Topik dan isi deskripsi | Durasi | Sampel visual |
|---|---|---|---|
| 20 | Persiapan dan perancangan, termasuk struktur data | 26:27 | [23:20](https://youtu.be/3v5fOQWUiuA?t=1400) |
| 21 | Tampilkan produk di dashboard; tautan aset produk dan banner | 17:50 | [16:10](https://youtu.be/iXJSF1GlFDc?t=970) |
| 22 | Halaman admin | 10:50 | [09:35](https://youtu.be/a0mVHKiLOXA?t=575) |
| 23 | Input produk | 34:56 | [32:40](https://youtu.be/elT_rYhhBL8?t=1960) |
| 24 | Ubah dan hapus produk | 20:38 | [16:30](https://youtu.be/ap7x6pOyx0s?t=990) |
| 25 | Tambahkan ke keranjang belanja | 12:29 | [11:40](https://youtu.be/aT9XD7ueEAU?t=700) |
| 26 | Detail keranjang belanja | 14:05 | [11:50](https://youtu.be/1qQX1PDr6II?t=710) |
| 27 | Hapus keranjang dan formulir pembayaran | 24:58 | [24:30](https://youtu.be/iqR_w25CXpk?t=1470) |
| 28 | Invoice penjualan di admin | 31:54 | [28:40](https://youtu.be/6U2Aa9Dk4P8?t=1720) |
| 29 | Detail invoice penjualan | 18:44 | [15:00](https://youtu.be/N-nyQmznwQU?t=900) |
| 30 | Detail produk | 14:33 | [13:45](https://youtu.be/XdH6wQW0Ibs?t=825) |
| 31 | Kategori produk | 19:49 | [15:00](https://youtu.be/n2x09zkGaEQ?t=900) |
| 32 | Pengelolaan stok | 06:31 | [05:25](https://youtu.be/7ofUKh8MPfs?t=325) |
| 33 | Login user | 34:13 | [31:40](https://youtu.be/W_YOM6HUAUs?t=1900) |
| 34 | Registrasi akun | 23:02 | [20:40](https://youtu.be/IeeZs7cKOoM?t=1240) |
| 35 | Logout | 12:11 | [11:05](https://youtu.be/BXOJ790j5EE?t=665) |

Deskripsi episode 23 dan 34 memberi nomor seri berbeda dari judul. Urutan tabel mengikuti posisi playlist dan nomor di judul.

## Cakupan praktikum yang terverifikasi

- Katalog, detail serta penyaringan per kategori. Halaman admin memasukkan nama, deskripsi, kategori, harga, stok, dan foto produk; produk dapat diubah dan dihapus.
- Keranjang dari sesi belanja, rincian dan total, hapus produk/kosongkan keranjang, registrasi dan login pembeli, formulir penerima/pengiriman/pilihan pembayaran, pembuatan invoice, detail invoice admin, pengurangan stok, dan logout.
- Bahan visual episode 21: [empat foto produk](https://drive.google.com/drive/folders/1aN1APUOC1MUh2KAl9LLT1bUJPbhGJ9ok?usp=sharing) dan [dua banner](https://drive.google.com/drive/folders/11XkEzZbuxwA3BiRkVcdmbCklBvQrj-lG?usp=sharing). Keenam JPG tersedia dan digunakan.
- Keluaran: aplikasi PHP/MVC dengan database MariaDB dan invoice tersimpan. PDF invoice dan PNG adalah hasil run lokal. Pilihan bank/ekspedisi dicatat untuk demo; tidak ada transfer dana atau pengiriman barang pada pengujian.
- Episode 20 pada [23:20](https://youtu.be/3v5fOQWUiuA?t=1400) menunjukkan unduhan CodeIgniter 3.1.10 serta contoh database `toko_online` dan tabel `tb_barang`. Implementasi lokal memakai patch kompatibel CodeIgniter 3.1.13, PHP 8.2.12, MariaDB 10.4.32, SB Admin 2 4.1.4, serta skema dengan database `tokoku` dan tabel `barang`. Skema persis, daftar pilihan formulir yang diwajibkan, data/harga asli yang wajib, dan ketentuan pengumpulan belum terkonfirmasi. Harga dan stok awal pada `demo.sql` adalah data contoh.
- Tidak ditemukan dokumen Week 9 lain yang menetapkan rubrik, berkas pengumpulan, atau video yang dinilai wajib.
