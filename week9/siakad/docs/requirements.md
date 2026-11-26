# Tugas 1: Sistem Informasi Akademik dengan CodeIgniter

Sumber: [playlist Framework Indonesia](https://www.youtube.com/playlist?list=PLce3Eyp7oY9_hXzGACf988F1ojvQlYmB0), 32 video. Judul, durasi, deskripsi lengkap, dan cuplikan storyboard tiap video diperiksa. YouTube tidak menampilkan trek caption atau panel transkrip pada halaman yang diperiksa. Timestamp berikut adalah titik sampel visual, bukan waktu instruksi pengumpulan.

| No. | Topik dan isi deskripsi | Durasi | Sampel |
|---|---|---|---|
| 1 | Persiapan: CodeIgniter, Bootstrap, SB Admin 2 | 28:34 | [00:40](https://youtu.be/VaA_dmqs5so?t=40), [06:30](https://youtu.be/VaA_dmqs5so?t=390) |
| 2 | Login dan logout | 39:10 | [36:00](https://youtu.be/YDP1naGfAZo?t=2160) |
| 3 | Halaman dashboard administrator | 24:44 | [20:20](https://youtu.be/yXvfXsvSZP8?t=1220) |
| 4 | Halaman Jurusan I | 29:32 | [27:50](https://youtu.be/72EnljdSYms?t=1670) |
| 5 | Ubah dan hapus jurusan | 21:52 | [19:10](https://youtu.be/6pBr-ca5_QE?t=1150) |
| 6 | Halaman Program Studi I | 32:42 | [28:00](https://youtu.be/jE_Wv8zVrLE?t=1680) |
| 7 | Ubah dan hapus program studi | 16:37 | [15:50](https://youtu.be/9E-EVkPuS2A?t=950) |
| 8 | Halaman Mata Kuliah I | 36:31 | [31:40](https://youtu.be/PpLY531b2mk?t=1900) |
| 9 | Detail, ubah, dan hapus mata kuliah | 31:11 | [28:00](https://youtu.be/tX9coGHnxfA?t=1680) |
| 10 | Halaman Mahasiswa I | 29:26 | [27:30](https://youtu.be/8-wb4kP7S8Y?t=1650) |
| 11 | Tambah mahasiswa | 33:24 | [31:50](https://youtu.be/dJbzaAXOT1U?t=1910) |
| 12 | Ubah dan hapus mahasiswa | 21:03 | [20:10](https://youtu.be/nAGhx0aMN08?t=1210) |
| 13 | Halaman Tahun Akademik I | 25:19 | [24:20](https://youtu.be/KaxRGEhtdLE?t=1460) |
| 14 | Halaman Tahun Akademik II | 18:14 | [15:10](https://youtu.be/cIwN2H5WTRY?t=910) |
| 15 | KRS I; deskripsi menyebut KHS | 21:47 | [20:40](https://youtu.be/ZsgLPN1H5h0?t=1240) |
| 16 | Tampilkan KRS menurut NIM dan tahun | 35:39 | [32:00](https://youtu.be/DsJKQfI30JY?t=1920) |
| 17 | Tambah entri KRS | 31:09 | [27:50](https://youtu.be/lqWXmin-f_o?t=1670) |
| 18 | Ubah dan hapus entri KRS | 15:32 | [10:50](https://youtu.be/jLfdbJ1zqhw?t=650) |
| 19 | Kartu Hasil Studi; bobot A/B/C/D = 4/3/2/1 kali SKS, lainnya 0 | 28:51 | [27:50](https://youtu.be/0A99grpNfHQ?t=1670) |
| 20 | Input Nilai I | 15:44 | [10:50](https://youtu.be/9YN_Dno4QYc?t=650) |
| 21 | Input Nilai II | 30:05 | [27:30](https://youtu.be/W9yhmMRcs8g?t=1650) |
| 22 | Simpan nilai dari formulir | 20:23 | [15:00](https://youtu.be/_yozd4IyjUw?t=900) |
| 23 | Formulir masuk transkrip | 11:04 | [10:55](https://youtu.be/Xeaei043Z1U?t=655) |
| 24 | Halaman Transkrip Nilai | 45:10 | [40:20](https://youtu.be/vlRp9rqRHEQ?t=2420) |
| 25 | Halaman Dosen | 35:35 | [33:00](https://youtu.be/SerlOi5DUdg?t=1980) |
| 26 | Halaman Users I | 31:35 | [27:30](https://youtu.be/N-qODZ8xUQ4?t=1650) |
| 27 | Ubah dan hapus user; daftar menampilkan username, email, level, blokir | 15:51 | [15:20](https://youtu.be/HQK2sfcuEns?t=920) |
| 28 | Halaman Identitas Website | 39:55 | [35:50](https://youtu.be/ZBg1qqDWm3k?t=2150) |
| 29 | Halaman Tentang Kampus | 26:41 | [24:20](https://youtu.be/6N6LoL4JEXU?t=1460) |
| 30 | Halaman Informasi Kampus | 37:51 | [36:00](https://youtu.be/MvAAWMAkkgU?t=2160) |
| 31 | Halaman Hubungi Kami | 25:33 | [24:30](https://youtu.be/oWXG2xBrDQc?t=1470) |
| 32 | Balas pesan dengan SMTP Gmail | 28:52 | [23:20](https://youtu.be/8-u1oi_Y5eY?t=1400) |

## Implementasi berdasarkan materi yang terverifikasi

- Input: akun admin, data master akademik dan website, NIM dan tahun untuk KRS/KHS, mata kuliah dan tahun untuk input nilai, NIM untuk transkrip, serta pesan pengunjung.
- Urutan penggunaan: masuk, isi data master, pilih NIM dan periode, kelola mata kuliah di KRS, masukkan nilai, lihat KHS dan transkrip. Halaman konten dan pesan dikelola terpisah. Episode 15 dikelompokkan sebagai KRS karena judul dan urutan episode 16–18; KHS muncul terpisah pada episode 19.
- Output: proyek PHP/MVC, skema dan data contoh MariaDB, portal dan dashboard, serta laporan hasil studi. PDF dan screenshot adalah bukti run, bukan format yang dinyatakan pengajar.
- Situs CodeIgniter pada episode 1 menampilkan 3.1.10 sebagai versi saat tutorial dibuat. Implementasi memakai patch kompatibel CodeIgniter 3.1.13, PHP 8.2.12, MariaDB 10.4.32, dan SB Admin 2 v4.1.4. Skema dan data demo lokal dipilih untuk menjalankan fitur. Pilihan level `user` dipakai sebagai akun tanpa akses administrator; seluruh pilihan level dari video belum terkonfirmasi. Skema persis, data wajib, instruksi pengumpulan, serta modul wajib versus opsional belum diketahui.
- Tidak ditemukan file instruksi terpisah untuk Week 9 di repositori. Kedua PRD dan playlist tutorial tidak menetapkan rubrik atau format LMS.
