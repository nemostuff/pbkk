# Validasi TokoKu

Edge memuat proyek yang disimpan dari server PHP lokal. Langkah dan hasil aktual dicatat dalam [uji-browser.txt](../output/uji-browser.txt).

| Kriteria | Status | Expected dan actual |
|---|---|---|
| Isi referensi dan scope | PARSIAL | Seluruh 16 video diinventaris dan disampel; daftar fitur diketahui. Rubrik dan skenario pengumpulan tidak ditemukan. |
| Aplikasi terpasang dan diuji | PASS | PHP, MariaDB, CodeIgniter, SB Admin 2, Edge dan JPG rujukan bekerja. |
| Aplikasi dibuka | PASS | Playlist dibuka di Edge; katalog dan admin dibuka dan dijalankan di Edge melalui server PHP. |
| Pekerjaan wajib dalam proyek native | PARSIAL | Proyek CodeIgniter berisi cakupan fitur tutorial yang dapat diidentifikasi. Kesesuaian dengan rubrik dosen belum dapat dinilai. |
| Proyek dapat dibuka kembali dan menghasilkan output | PASS untuk lokal | Katalog, detail, filter, keranjang, registrasi, login, checkout, stok, produk admin, invoice, dan logout lulus. Invoice tetap ada setelah dibuka ulang. |
| Bukti uji aktual | PASS | Sembilan PNG dari Edge, log browser dan PDF invoice satu halaman. Query MariaDB mengonfirmasi dua unit × Rp325.000, total Rp650.000, stok 12 → 10. Console hanya mencatat respons 403/404 yang termasuk alur pembatasan akses. |
| Format pengumpulan | BLOCKED | Tidak ditemukan ketentuan dosen mengenai format atau LMS. |

Uji tambahan pada database terpisah: harga yang berubah saat formulir checkout terbuka menampilkan total baru dan menolak formulir lama. Permintaan dua unit saat stok diturunkan menjadi satu juga ditolak. Query MariaDB memastikan kedua penolakan tidak menciptakan invoice atau mengurangi stok.

Reproduksi utama: gunakan database dari seed awal, buka detail **Sepatu Olahraga**, masukkan 2 unit ke keranjang, buat akun pembeli dan masuk, pilih JNE dan BCA, lalu klik **Buat Pesanan**. Periksa total, stok tersisa, dan halaman admin **Invoice Penjualan → Detail Invoice**. Karena ini checkout simulasi, invoice berstatus pembayaran belum diverifikasi.
