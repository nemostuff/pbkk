# Deploy H?cha melalui Vercel

Paket ini memiliki dua folder layanan. Folder `backend/` berisi aplikasi
CodeIgniter 4. Folder `vercel/` berisi konfigurasi domain dan penerusan rute.

## 1. Terbitkan backend PHP

1. Untuk hosting PHP, unggah isi `backend/`, jalankan
   `composer install --no-dev --prefer-dist --optimize-autoloader`, dan
   arahkan document root ke `public/`. Gunakan PHP 8.2 atau lebih baru
   dengan ekstensi intl, mbstring, dan mysqli. Aktifkan rewrite Apache.
2. Siapkan database MySQL atau MariaDB di hosting. Salin `.env.example`
   menjadi `.env` pada server, isi koneksi database, dan gunakan URL
   HTTPS backend sementara pada `app.baseURL`.
3. Jalankan `php spark migrate --all` untuk skema dan katalog awal.
   File `database.sql` tersedia jika Anda memilih impor manual.
   Tambahkan kredensial admin melalui environment hosting dan jalankan
   `php spark hocha:admin` untuk membuat akun admin produksi.
4. Pastikan `writable/` dapat ditulis dan tetap tersedia saat deploy ulang.
   Akses `/health` melalui URL HTTPS backend.

Untuk hosting Docker, gunakan `backend/` sebagai build context.
Dockerfile memasang Composer dan menjalankan migrasi. Gunakan MySQL
atau MariaDB, port web 80, dan volume `/var/www/html/writable`.
Set variabel `HOCHA_APP_URL`, `HOCHA_COOKIE_SECURE`, `HOCHA_DB_HOST`,
`HOCHA_DB_PORT`, `HOCHA_DB_NAME`, `HOCHA_DB_USER`, dan
`HOCHA_DB_PASSWORD`. Untuk pembuatan admin awal, isi
`HOCHA_ADMIN_EMAIL` dan `HOCHA_ADMIN_PASSWORD`.

## 2. Hubungkan domain Vercel

1. Ganti kedua tujuan `https://backend-hocha.example` di
   `vercel/vercel.json` dengan URL HTTPS backend, dan pertahankan
   jalur `/:path*` pada aturan kedua.
2. Impor repositori ke Vercel. Atur Root Directory ke `vercel` dan pilih
   Framework Preset **Other**. Proyek ini tidak membutuhkan build command.
3. Setelah Vercel memberi domain produksi, ganti `HOCHA_APP_URL` di Docker
   atau `app.baseURL` di hosting PHP ke domain Vercel itu.
   Aktifkan `HOCHA_COOKIE_SECURE=true` atau `cookie.secure = true`.
4. Melalui URL Vercel, uji `/health`, katalog, login, keranjang, checkout QR,
   dan unggah foto admin.

Simpan kata sandi admin dan koneksi database di environment hosting backend.
Paket ini memuat skema dan katalog contoh. Data pesanan dan akun XAMPP
tidak ikut diekspor.

Referensi: [Vercel external rewrites](https://vercel.com/docs/routing/rewrites#rewrites-to-external-origins).
