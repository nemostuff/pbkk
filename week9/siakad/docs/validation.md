# Validasi SIAKAD

Pengujian menggunakan halaman proyek yang disimpan, server PHP dari folder proyek, MariaDB lokal, dan Microsoft Edge. Log langkah yang lulus: [uji-browser.txt](../output/uji-browser.txt).

| Kriteria | Status | Expected dan actual |
|---|---|---|
| Isi referensi dan scope | PARSIAL | 32 video diinventaris dan disampel; format dan pilihan bagian wajib dari dosen tidak ditemukan. |
| Aplikasi terpasang dan diuji | PASS | PHP, MariaDB, dan Edge bekerja. CodeIgniter serta CSS SB Admin 2 dimuat dari proyek. |
| Aplikasi dibuka | PASS | XAMPP Control Panel dan Edge dibuka. Portal dan administrator dimuat melalui server PHP. |
| Pekerjaan wajib dalam proyek native | PARSIAL | Proyek PHP/CodeIgniter, skema MariaDB, dan fitur sesuai cakupan tutorial tersedia. Kesesuaian persis dengan spesifikasi pengumpulan belum dapat dinilai. |
| Buka kembali dan hasil | PASS untuk lokal | Masuk, CRUD delapan modul, KRS, input nilai, KHS, transkrip, pengelolaan halaman kampus, pesan masuk dan keluar sesi diuji. User diblokir atau tanpa level admin tidak dapat masuk ke admin. KRS: 5 → 8 → 5 SKS saat tambah/hapus; uji ubah mata kuliah pada database terpisah menghasilkan 5 → 6 SKS dan nilai lama tidak terbawa. Setelah nilai IF102 menjadi C pada database demo utama, KHS dan transkrip menunjukkan 3,20. |
| Hasil/bukti aktual | PASS untuk uji lokal | Delapan PNG ditangkap dari Edge dan satu PDF transkrip diekspor langsung dari halaman. Log runtime browser kosong saat alur utama. |
| SMTP loopback | PASS | Server SMTP uji di `127.0.0.1` menerima penerima dan isi balasan; status “Balasan terkirim” bertahan setelah buka ulang. SMTP loopback tidak menguji TLS atau Gmail. |
| Gmail SMTP langsung | BLOCKED | Pengiriman ke Gmail membutuhkan kredensial yang sah; form menolak pengiriman bila belum dikonfigurasi. |
| Format pengumpulan | BLOCKED | Tidak ada lembar/rubrik dosen yang menentukan format. |

Reproduksi: masuk dengan akun dari README. Buka KRS dengan NIM `20260001` dan Ganjil `2026/2027`, tambahkan Algoritma, coba lagi untuk memeriksa penolakan duplikasi, lalu hapus. Ubah nilai Basis Data ke C pada Input Nilai dan lihat IPS 3,20 di KHS serta IPK 3,20 di Transkrip Nilai. Cetak halaman transkrip ke PDF dari browser.
