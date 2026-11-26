# Persiapan lingkungan TokoKu

- Windows 11 Home Single Language x64 (10.0.26200), Git Bash dan PowerShell, desktop Session 1. XAMPP di `C:\xampp` menyediakan PHP 8.2.12, MariaDB 10.4.32 dan Apache 2.4.58. Edge 158 dibuka untuk playlist, lalu profil otomatisasi membuka proyek.
- Dependensi resmi CodeIgniter 3.1.13 dan SB Admin 2 v4.1.4 dipasang ke proyek ini dari arsip dan hash lokal yang dicatat di [log Tugas 1](../../siakad/docs/setup-log.md). Penyesuaian deprecation PHP 8.2 untuk CodeIgniter 3 diterapkan di `index.php`. `yt-dlp --list-subs` mengonfirmasi tidak ada caption resmi/otomatis untuk video awal.
- Foto `hp.jpg`, `kamera.jpg`, `laptop.jpg`, `sepatu.jpg` dan `slider1.jpg`, `slider2.jpg` diunduh dari dua folder publik yang dirujuk deskripsi episode 21. Unduhan diperiksa sebagai JPEG dan startup katalog menguji pemuatan aset.
- MariaDB dari XAMPP berjalan pada `127.0.0.1:3319`. Database `tokoku` dan akun `tokoku_local` dibuat terpisah dari SIAKAD. `mysql.exe -h 127.0.0.1 -P 3319 -u root tokoku` dipakai untuk impor `database.sql` dan `demo.sql`; akun aplikasi memiliki izin SELECT/INSERT/UPDATE/DELETE.
- `C:\xampp\php\php.exe -S 127.0.0.1:8320` dijalankan dari folder proyek, sekarang di `week9/tokoku/`; halaman mengembalikan HTTP 200. Semua file PHP aplikasi lolos syntax lint. Alur asli dijalankan di Edge dan penyimpanan diverifikasi kembali lewat query MariaDB.
- Impor bersih kedua (`tokoku_verifikasi`) menguji login seed dan perubahan harga/stok selama checkout tanpa mengubah invoice atau stok pada database demo utama.
