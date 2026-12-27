# TIKETIN

Laporan tugas week 14 untuk praktikum **Aplikasi Tiket Event dengan CodeIgniter 4** pada mata kuliah Web Framework. TIKETIN adalah proyek kuis mandiri CodeIgniter 4 yang mengelola alur event dari publikasi dan penjualan tiket, pembayaran simulasi, penerbitan e-tiket QR, validasi kehadiran, hingga laporan PDF dan Excel. Aplikasi memakai MariaDB/MySQL, antarmuka Bahasa Indonesia, dan aset lokal.

Status implementasi: MVP lokal sudah berjalan end-to-end untuk keempat peran. Ketentuan yang belum terpenuhi dilaporkan terbuka pada bagian [Batasan](#batasan) dan [requirements-traceability.md](docs/requirements-traceability.md).

Direktori proyek: `week14/tiketin`  
URL lokal: <http://localhost:8083/>

---

## Penjelasan Program

TIKETIN memisahkan katalog publik, portal pelanggan, panel pengelolaan Admin/Penyelenggara, dan mode validasi Petugas Tiket. Pengunjung dapat mencari dan memfilter event tanpa masuk. Pelanggan dapat mendaftar, memilih kategori tiket, mengisi data peserta, membuat pesanan dengan batas pembayaran, lalu melihat e-tiket setelah pembayaran terverifikasi.

Admin mengelola pengguna, kategori event, event, kategori tiket, penugasan penyelenggara dan petugas, pengaturan biaya admin serta tenggat pembayaran. Penyelenggara hanya dapat mengelola event miliknya. Petugas hanya dapat memvalidasi tiket untuk event yang ditugaskan. Pembayaran pada lingkungan lokal memakai simulator bertanda tangan HMAC; tidak ada uang yang dipindahkan.

Tujuan kuis ini adalah membangun aplikasi nyata dengan CodeIgniter 4, database relasional, autentikasi berbasis peran, transaksi stok tiket, callback pembayaran terverifikasi, e-tiket PDF dengan QR unik, check-in tanpa duplikasi, laporan, pengujian otomatis, serta dokumentasi yang jujur mengenai batasannya.

### Arsitektur dan Komponen Utama

| Berkas | Fungsi |
| --- | --- |
| `app/Config/Routes.php`, `app/Filters/AuthFilter.php`, `RoleFilter.php` | Memetakan route dan membatasi akses berdasarkan sesi, peran, status akun, dan kepemilikan data |
| `app/Controllers/EventController.php`, `AuthController.php` | Menangani katalog publik, detail event, registrasi, login, logout, dan profil pelanggan |
| `app/Controllers/BookingController.php`, `ETicketController.php` | Menangani checkout, reservasi, riwayat pesanan, bukti transaksi, e-tiket, dan unduhan PDF |
| `app/Controllers/ManagementController.php`, `PaymentController.php` | CRUD event, kategori, pengguna, penugasan petugas, pengaturan, pembayaran simulasi, dan webhook |
| `app/Controllers/ValidationController.php`, `ReportController.php` | Menangani pemindaian QR/check-in, dashboard, laporan, serta ekspor PDF/XLSX |
| `app/Services/BookingService.php`, `PaymentService.php`, `TicketService.php` | Mengatur transaksi reservasi, stok, kedaluwarsa, penyelesaian pembayaran, refund simulasi, dan penerbitan tiket |
| `app/Services/PaymentProvider.php`, `PaymentSimulator.php`, `ValidationService.php`, `ReportService.php` | Kontrak penyedia pembayaran, simulator HMAC, validasi check-in, dan dataset laporan |
| `app/Services/QRCodeService.php`, `app/Commands/ExpireBookings.php` | Membuat QR PNG dan melepas stok pesanan yang melewati tenggat |
| `app/Models/TiketinStore.php`, `EventCatalog.php` | Akses data dengan query builder, bound value, transaksi, dan filter kepemilikan/penugasan |
| `app/Database/Migrations/`, `app/Database/Seeds/DemoSeeder.php` | Membuat skema 13 tabel inti beserta `app_settings`, dan mengisi data demonstrasi |
| `app/Views/`, `public/assets/` | View server-side, CSS, JavaScript, font Inter, Bootstrap 5, Bootstrap Icons, DataTables, Chart.js, dan qr-scanner lokal |
| `app/Views/pdf/` | Template PDF e-tiket, bukti transaksi, dan laporan |
| `tests/`, `screenshots/`, `docs/` | Pengujian integrasi/browser, tangkapan layar, dan dokumentasi teknis |

Dependensi utama yang terpasang: CodeIgniter 4.7.6, Dompdf 3.1.6, Endroid QR Code 5.1.0, PhpSpreadsheet 5.12.0, PHPUnit 10.5.67, Bootstrap 5.3.8, DataTables, Chart.js 4.5.1, qr-scanner, dan Inter. Semua aset antarmuka disajikan secara lokal.

### Pemenuhan Cakupan Praktikum

| Materi | Implementasi |
| --- | --- |
| Autentikasi dan sesi | Registrasi pelanggan, login empat peran, logout, regenerasi session ID, hash kata sandi, rate limit login, aktivasi/nonaktif pengguna, dan pembatasan Super Admin terakhir |
| RBAC dan kepemilikan data | Filter peran pada route; penyelenggara dibatasi pada event miliknya; petugas dibatasi pada event penugasan; pelanggan hanya melihat pesanan dan tiketnya |
| Manajemen event dan kategori | CRUD kategori event, event, kategori tiket, unggah poster WebP tervalidasi, arsip event, penugasan penyelenggara dan petugas |
| Katalog publik | Beranda, lima kategori, event populer dari penjualan terverifikasi, pencarian, filter kategori/lokasi/tanggal/harga, urutan, paginasi, dan empty state |
| Booking dan stok | Harga dihitung server-side, kuota dikunci dalam transaksi, reservasi melepas stok saat kedaluwarsa atau dibatalkan, batas maksimum per pesanan |
| Pembayaran simulasi | Percobaan pembayaran, callback HMAC-SHA256, verifikasi nominal dan tanda tangan, idempotensi callback, rekonsiliasi pembayaran terlambat, dan refund simulasi |
| E-tiket dan QR | E-tiket hanya terbit setelah pembayaran terverifikasi, token QR acak 256-bit unik, halaman **Tiket Saya**, dan unduhan PDF ber-QR |
| Validasi kehadiran | Scanner kamera atau input kode manual, validasi kecocokan event, penolakan tiket terpakai, dan pencegahan check-in ganda |
| Dashboard dan laporan | Statistik dari data aktual, grafik Chart.js, tujuh jenis laporan dengan filter, serta unduhan PDF dan XLSX |
| Antarmuka | Token warna PRD, Responsif desktop/mobile, komponen tiket bergaya sobekan, fokus keyboard, dan penyempurnaan unslop |
| Keamanan | CSRF pada route browser, escaping output, query berparameter, validasi unggahan, cookie sesi, dan webhook dengan tanda tangan |

Implementasi mengikuti [PRD Aplikasi TIKETIN](../PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf) dan [ketentuan tugas week 14](../prompt.md). Kesesuaian tiap kebutuhan FR-001 sampai FR-068 dan NFR dicatat pada [requirements-traceability.md](docs/requirements-traceability.md).

### Alur Pemesanan, Pembayaran, dan Check-in

```text
Admin/Penyelenggara → publikasikan event → buka kategori tiket dan jadwal penjualan
Pelanggan → pilih event → isi kategori, jumlah, dan data peserta → tinjau total
BookingService → kunci kuota → simpan booking Pending → reservasi stok
PaymentService → buat percobaan bayar → callback bertanda tangan → verifikasi nominal
TicketService → terbitkan e-tiket dan token QR unik → unduh PDF
Petugas → pindai QR/input kode → validasi event dan status → catat check-in sekali
ReportService → ringkas dashboard dan ekspor laporan PDF/XLSX
```

Jika pembayaran tidak selesai sebelum tenggat, `php spark bookings:expire` mengubah pesanan menjadi kedaluwarsa dan melepas stok satu kali. Callback sukses yang datang setelah kedaluwarsa atau setelah pembayaran lain menang dicatat untuk rekonsiliasi tanpa menerbitkan tiket kedua.

### Route dan Hak Akses

| Metode | URL | Akses |
| --- | --- | --- |
| GET | `/`, `/events`, `/events/{slug}`, `/login`, `/register`, `/ketentuan-demo` | Publik |
| POST | `/auth/login`, `/auth/register`, `/logout` | Publik atau pengguna aktif |
| POST | `/webhooks/payment` | Penyedia pembayaran; diautentikasi dengan tanda tangan HMAC, bukan sesi |
| GET, POST | `/customer/dashboard`, `/customer/profile`, `/customer/bookings`, `/customer/bookings/{code}`, `/customer/bookings/{code}/receipt`, `/customer/checkout/{slug}`, `/customer/payments`, `/customer/tickets`, `/customer/tickets/{code}/pdf` | Pelanggan |
| GET, POST, PUT, DELETE | `/{admin\|organizer}/events`, `/{admin\|organizer}/ticket-categories` beserta form dan aksinya | Admin; Penyelenggara hanya event miliknya |
| GET, POST | `/{admin\|organizer}/dashboard`, `/bookings`, `/payments`, `/participants`, `/scanner`, `/validate`, `/check-ins`, `/reports`, `/reports/{pdf\|xlsx}` | Admin dan Penyelenggara sesuai cakupan event |
| GET, POST, PUT, DELETE | `/admin/users`, `/admin/event-categories`, `/admin/settings` | Admin |
| POST | `/admin/events/{id}/officers` | Admin |
| GET, POST | `/officer/dashboard`, `/officer/scanner`, `/officer/events`, `/officer/validate`, `/officer/check-ins` | Petugas Tiket sesuai event penugasan |

Semua form perubahan data memakai token CSRF. Tamu yang membuka route terproteksi diarahkan ke halaman Masuk, sedangkan peran yang tidak sesuai mendapat HTTP 403. Sumber lengkap route ada di [routes.md](docs/routes.md).

### Database dan Relasi

Database `db_tiketin` memakai MariaDB/MySQL InnoDB dengan 13 tabel inti PRD: `roles`, `users`, `event_categories`, `events`, `ticket_categories`, `bookings`, `booking_items`, `payments`, `e_tickets`, `check_ins`, `payment_logs`, `activity_logs`, dan `event_officers`, ditambah `app_settings` untuk biaya admin dan tenggat pembayaran. Tabel tambahan dan kolom pendukung didokumentasikan di [database-design.md](docs/database-design.md).

Relasi utama: role memiliki banyak user; user menyelenggarakan banyak event; kategori event memiliki banyak event; event memiliki banyak kategori tiket, booking, dan penugasan petugas; booking memiliki banyak item dan percobaan pembayaran; item booking memiliki banyak e-tiket; e-tiket memiliki paling banyak satu check-in; pembayaran memiliki banyak log callback. Diagram Mermaid tersedia di [ERD.md](docs/ERD.md) dan ekspor SQL di [database-schema.sql](docs/database-schema.sql).

Nominal disimpan sebagai `DECIMAL(16,0)` Rupiah bulat. Waktu event dan stempel waktu aplikasi memakai zona `Asia/Jakarta` (WIB); format tampilan tanggal memakai Bahasa Indonesia.

### Pembayaran Simulasi, E-Tiket, QR, dan Laporan

Pembayaran lokal memakai `PaymentSimulator` yang aktif hanya pada lingkungan `development`/`testing` dengan `tiketin.simulatorSecret` minimal 32 karakter. Pelanggan membuat percobaan pembayaran, lalu Admin atau Penyelenggara memilih hasil di menu **Pembayaran** dan menekan **Kirim callback**. Simulator mengirim JSON bertanda tangan `X-Tiketin-Signature` ke `/webhooks/payment`. Status `Paid` yang terverifikasi mengunci booking, memindahkan stok reservasi ke terjual, dan menerbitkan satu e-tiket per peserta.

Setiap e-tiket memiliki kode tiket dan token QR unik. Pelanggan melihat QR di **Tiket Saya** serta mengunduh PDF e-tiket; bukti transaksi tersedia terpisah pada detail pesanan. Petugas membuka **Validasi Tiket**, memilih event penugasan, lalu memindai QR melalui kamera atau mengetik kode tiket. Tiket untuk event lain, tiket belum lunas, tiket tidak dikenal, dan tiket yang sudah dipakai ditolak.

Menu **Laporan** menyediakan tujuh jenis laporan: daftar event, penjualan tiket, transaksi pembayaran, pendapatan per event, penjualan per kategori tiket, daftar peserta, dan kehadiran peserta. Filter dapat digabungkan dan hasilnya diunduh sebagai PDF atau Excel. Dashboard Admin/Penyelenggara merangkum data aktual dari database. Panduan teknis keamanan dan kontrak callback ada di [security.md](docs/security.md).

### Pembaruan Antarmuka

Arah visual: katalog event untuk penonton kota dengan portal operasional yang tenang bagi penyelenggara dan petugas. Energi 2, Irama 2, Gerak 1. Navy `#123B72` memegang navigasi dan hero, amber `#F59E0B` hanya menjadi aksen tiket, dan permukaan putih di atas latar `#F1F5F9` menjaga hierarki. Poster event tampil lebih dulu, sedangkan garis putus-putus membedakan kartu tiket dari kartu biasa.

Penyempurnaan unslop dilakukan dalam mode polish tanpa mengubah fitur, route, maupun token warna PRD. Ringkasan perubahan per pass:

| Pass | Perubahan |
| --- | --- |
| Spacing | Skala jarak diseragamkan ke kelipatan 4px, padding kartu/form disederhanakan, dan ritme section dirapikan |
| Color | Warna tint berlebih dikurangi, border dikuatkan hanya pada kontrol, dan bayangan berwarna diganti bayangan netral tipis |
| Icons | Ukuran serta posisi ikon Bootstrap Icons diseragamkan dan ikon dekoratif diberi `aria-hidden` |
| Copy | Judul, label tombol, dan pesan diseragamkan ke sentence case; copy hero dan kartu dibuat lebih spesifik |
| Type | Bobot font ekstrem 760–900 diganti 500–600, letter-spacing negatif berlebihan dihapus, dan angka memakai tabular numerals |
| Layout | Grid statistik dashboard diberi satu angka utama, leaderboard, grafik utama, dan daftar pendukung; navigasi portal dirapikan |
| Details | Radius, border, focus ring, status, pagination, dan state hover/active disatukan |
| Visuals | Kartu event memakai motif sobekan tiket yang konsisten; foto event dan poster tetap berasal dari aset lokal |
| Motion | Transisi hover/focus dibatasi dan dihormati oleh `prefers-reduced-motion` |

Tangkapan layar di folder [`screenshots/`](screenshots/) sudah diperbarui setelah perubahan ini.

---

## Prasyarat Sistem

- PHP 8.2 atau lebih baru dengan ekstensi `intl`, `mbstring`, `mysqli`, `openssl`, `fileinfo`, `gd` dengan dukungan WebP, DOM/XML, `zip`, dan `sqlite3` untuk tes bawaan.
- Composer 2 untuk memasang CodeIgniter 4.7, Dompdf, Endroid QR Code, dan PhpSpreadsheet.
- MariaDB 10.4+ atau MySQL 8+ dengan InnoDB.
- Browser modern. Kamera memerlukan `localhost` atau HTTPS.
- Node.js 22 dan Playwright/Chrome hanya diperlukan untuk pengujian browser otomatis. Untuk verifikasi QR PDF diperlukan modul `pdfjs-dist`, `@napi-rs/canvas`, dan `jsqr` bila ingin menguji dekode QR.

Pada mesin Windows pengerjaan digunakan PHP 8.2.12 XAMPP, Composer 2.11.3, MariaDB 10.4.32 pada port `3311`, dan Chrome. Verifikasi ulang akhir dilakukan di Linux dengan PHP 8.3.37, MariaDB 10.11, Node.js 22, dan Chrome headless.

## Cara Menjalankan dari Awal

### 1. Memasang Dependensi

Dari akar repositori:

```sh
cd week14/tiketin
composer install
```

### 2. Menyiapkan Database

Jalankan MariaDB/MySQL, lalu buat database utama dan database pengujian:

```sql
CREATE DATABASE IF NOT EXISTS db_tiketin CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
CREATE DATABASE IF NOT EXISTS db_tiketin_test CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
GRANT ALL PRIVILEGES ON db_tiketin.* TO 'tiketin_app'@'%';
GRANT ALL PRIVILEGES ON db_tiketin_test.* TO 'tiketin_app'@'%';
FLUSH PRIVILEGES;
```

Salin `.env.example` menjadi `.env`, lalu sesuaikan kredensial lokal. Jangan commit `.env`.

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8083/'
database.default.hostname = 127.0.0.1
database.default.database = db_tiketin
database.default.username = tiketin_app
database.default.password = isi_sandi_lokal_anda
database.default.DBDriver = MySQLi
database.default.port = 3306
database.default.strictOn = true
tiketin.demoPassword = isi_sandi_demo_minimal_12_karakter
tiketin.simulatorSecret = isi_secret_acak_minimal_32_karakter
```

Hindari memakai secret contoh di atas. Pada XAMPP yang memakai port TCP lain, sesuaikan `database.default.port`, misalnya `3311`.

### 3. Menjalankan Migrasi dan Seeder

```sh
php spark migrate:status
php spark migrate
php spark db:seed DemoSeeder
```

Migrasi membuat seluruh tabel dari nol. Seeder hanya berjalan pada lingkungan `development`/`testing`, membutuhkan `tiketin.demoPassword` minimal 12 karakter, dan mengisi empat akun, lima kategori event, serta lima belas event demonstrasi dengan tiga kategori tiket per event.

### 4. Menyiapkan Akun Demo

Semua akun demo memakai nilai `tiketin.demoPassword` dari `.env` pada mesin lokal. Kata sandi tidak ditulis di README atau repositori.

| Akun | Peran |
| --- | --- |
| `admin@tiketin.test` | Super Admin: pengguna, kategori event, event, kategori tiket, penugasan, pembayaran, laporan, pengaturan |
| `organizer@tiketin.test` | Penyelenggara: event miliknya, kategori tiket, pemesanan, pembayaran, peserta, validasi, laporan |
| `officer@tiketin.test` | Petugas Tiket: event penugasan, pemindai QR, validasi manual, riwayat check-in |
| `customer@tiketin.test` | Pelanggan: katalog, checkout, pembayaran, tiket, bukti transaksi, profil |

Registrasi mandiri selalu membuat akun pelanggan. Event demo bersifat fiktif dan memakai foto ilustrasi yang kreditnya dicatat di [event-photo-credits.md](docs/event-photo-credits.md).

### 5. Menjalankan Aplikasi dan Penjadwal

```sh
php spark routes
php spark serve --host localhost --port 8083
```

Buka <http://localhost:8083/>. Tekan `Ctrl+C` untuk menghentikan server, lalu ulangi perintah `serve` untuk memulai kembali. Jika memakai port lain, sesuaikan `app.baseURL` dan opsi `--port`.

Jalankan pelepasan stok kedaluwarsa secara berkala, minimal sekali per menit pada produksi:

```sh
php spark bookings:expire
```

Pada Linux dapat memakai cron `* * * * * cd /path/tiketin && php spark bookings:expire`; pada Windows gunakan Task Scheduler satu menit. Detail deployment ada di [deployment.md](docs/deployment.md).

### 6. Menjalankan Pengujian

Siapkan `db_tiketin_test` dan arahkan sementara konfigurasi database ke database tersebut, atau sesuaikan `.env` khusus pengujian. Lalu jalankan:

```sh
TIKETIN_TEST_MODE=1 php spark migrate
TIKETIN_TEST_MODE=1 php spark db:seed DemoSeeder
TIKETIN_TEST_MODE=1 php vendor/bin/phpunit --no-coverage --testdox
```

Untuk pengujian browser, jalankan aplikasi pada port `8084` dengan database uji dan kredensial simulator yang valid:

```sh
TIKETIN_URL=http://localhost:8084 \
PLAYWRIGHT_MODULE=/path/ke/node_modules/playwright \
CHROME_EXE=/usr/bin/google-chrome \
TIKETIN_SCREENSHOTS=1 \
node tests/browser/workflow.cjs
```

Opsional, atur `PDF_TEST_MODULES` ke folder `node_modules` yang berisi `pdfjs-dist`, `@napi-rs/canvas`, dan `jsqr` untuk menguji dekode QR PDF, serta `TIKETIN_VIRTUAL_CAMERA=1` untuk menguji kamera dengan video sintetis.

---

## Panduan Penggunaan dan Tangkapan Layar

### 1. Beranda, Katalog, dan Detail Event

Beranda menampilkan hero pencarian, lima kategori, event mendatang, dan langkah memesan tiket. Halaman **Jelajahi event** menambahkan filter nama, kategori, lokasi, tanggal, harga maksimum, dan urutan. Detail event menampilkan jadwal, lokasi, deskripsi, status tiap kategori tiket, sisa kuota, periode penjualan, dan tombol pemesanan.

![Beranda TIKETIN desktop](screenshots/homepage-desktop.png)
![Beranda TIKETIN pada layar ponsel](screenshots/homepage-mobile.png)
![Daftar event dengan filter pencarian](screenshots/event-list.png)
![Detail event dengan kategori tiket dan status ketersediaan](screenshots/event-detail.png)

### 2. Registrasi, Masuk, dan Dashboard Pelanggan

Pelanggan baru mendaftar melalui **Daftar**. Setelah masuk, pelanggan diarahkan ke dashboard yang merangkum pesanan menunggu pembayaran, pesanan lunas, dan event yang akan dihadiri.

![Halaman masuk](screenshots/login.png)
![Halaman registrasi pelanggan](screenshots/register.png)
![Dashboard pelanggan](screenshots/customer-dashboard.png)

### 3. Memilih Tiket dan Checkout

Dari detail event, klik **Pilih tiket**. Pilih jumlah untuk tiap kategori dan isi nama serta email setiap peserta. Halaman tinjauan menampilkan rincian harga dari server sebelum pesanan dibuat. Total contoh pada pengujian adalah Rp330.000 untuk satu tiket Regular dan satu tiket VIP termasuk biaya admin.

![Formulir pemilihan tiket dan data peserta](screenshots/booking.png)
![Ringkasan checkout sebelum membuat pesanan](screenshots/checkout.png)

### 4. Pembayaran Simulasi

Halaman detail pesanan menampilkan tenggat dan tombol **Buat pembayaran simulasi**. Setelah percobaan dibuat, Admin atau Penyelenggara memilih hasil pada menu **Pembayaran** lalu mengirim callback. Status lunas menampilkan tautan unduh bukti transaksi.

![Percobaan pembayaran simulasi](screenshots/payment.png)
![Pesanan lunas dan tiket yang diterbitkan](screenshots/payment-success.png)

### 5. Riwayat Pesanan, Tiket, dan PDF

Menu **Pesanan** menyimpan riwayat transaksi. Menu **Tiket Saya** menampilkan QR unik untuk tiap peserta dan tombol unduh PDF. PDF e-tiket memuat informasi event, peserta, kode tiket, dan QR yang dapat didekode.

![Riwayat pesanan pelanggan](screenshots/booking-history.png)
![Daftar e-tiket dengan QR](screenshots/my-tickets.png)
![Contoh PDF e-tiket dengan QR](screenshots/e-ticket-pdf.png)

### 6. Panel Admin dan Penyelenggara

Dashboard menampilkan pendapatan terverifikasi, jumlah tiket, pesanan, check-in, grafik penjualan harian, ringkasan pendapatan, kategori, status pesanan, serta daftar terbaru. Admin mengelola pengguna, event, kategori tiket, penugasan petugas, dan pengaturan. Penyelenggara melihat cakupan event miliknya saja.

![Dashboard Admin dengan data aktual](screenshots/admin-dashboard.png)
![Pengelolaan pengguna dan filter peran](screenshots/user-management.png)
![Daftar event untuk pengelolaan](screenshots/event-management.png)
![Formulir tambah event dengan unggah poster](screenshots/event-create.png)
![Pengelolaan kategori tiket](screenshots/ticket-management.png)
![Dashboard penyelenggara](screenshots/organizer-dashboard.png)

### 7. Validasi Tiket oleh Petugas

Petugas memilih event penugasan, membuka kamera atau mengetik kode tiket, lalu menekan **Validasi tiket**. Pesan sukses menampilkan nama peserta. Tiket yang sama ditolak saat dipindai ulang, dan kamera yang tidak tersedia diarahkan ke input manual.

![Dashboard petugas dan pemilih event](screenshots/officer-dashboard.png)
![Halaman pemindai QR petugas](screenshots/qr-scanner.png)
![Validasi tiket berhasil](screenshots/qr-validation-success.png)
![Validasi tiket terpakai ditolak](screenshots/qr-validation-rejected.png)
![Validasi melalui kamera virtual dengan QR sintetis](screenshots/qr-camera-success.png)

### 8. Laporan

Menu **Laporan** menyediakan filter jenis laporan, event, kategori event, tanggal, status pembayaran, kategori tiket, dan kehadiran. Tombol **Unduh PDF** dan **Unduh Excel** mengekspor data sesuai filter.

![Laporan kehadiran peserta dengan ringkasan dan ekspor](screenshots/reports.png)

### 9. Bukti Teknis

Tangkapan layar skema database dan daftar route diambil dari MariaDB dan keluaran `php spark routes` yang berjalan.

![Skema database TIKETIN di MariaDB](screenshots/database-schema.png)
![Daftar route CodeIgniter TIKETIN](screenshots/routes.png)

Seluruh 28 tangkapan layar tersedia di [`screenshots/`](screenshots/). Tangkapan layar alur aplikasi diambil ulang dari aplikasi yang berjalan pada database uji yang baru dimigrasi dan diisi `DemoSeeder`.

---

## Skenario Pengujian

| Pengujian | Hasil |
| --- | --- |
| Migrasi dan seeder | `php spark migrate` dan `php spark db:seed DemoSeeder` berhasil pada `db_tiketin` dan `db_tiketin_test` yang dibuat ulang; migration status menunjukkan batch 1 |
| Sintaks PHP | 122 berkas PHP di `app`, `public`, dan `tests` lolos `php -l` |
| PHPUnit | **15 tes lulus dengan 63 asersi**, termasuk reservasi bersamaan, pembayaran terlambat, dan check-in bersamaan |
| Pengujian browser | **42 kasus TC lulus di browser** tanpa exception JavaScript; digabung dengan 8 TC yang dijalankan PHPUnit, seluruh **TC-01 sampai TC-50 lulus** |
| Pembayaran dan webhook | Callback valid menyelesaikan pesanan; tanda tangan salah ditolak 401; nominal salah ditolak 422; callback ulang tidak menggandakan tiket |
| E-tiket dan PDF | Dua tiket dengan QR berbeda terbit; PDF terunduh; QR pada PDF berhasil didekode ke token yang diharapkan |
| Check-in | Input manual dan kamera virtual berhasil; pemindaian ulang ditolak; hanya satu check-in tersimpan per tiket |
| Laporan | Tujuh jenis laporan dapat difilter; unduhan PDF valid dan XLSX berisi worksheet |
| Hak akses dan keamanan | Tamu dialihkan ke login, peran salah mendapat 403, data milik pengguna lain 404, CSRF tanpa token 403, XSS/SQL injection smoke test lulus |
| Responsif | Beranda, checkout, dan scanner diuji pada viewport 390px dan 768px tanpa overflow horizontal; skip link dapat difokuskan dengan Tab |
| Verifikasi lingkungan | Verifikasi akhir dijalankan pada Linux: PHP 8.3.37, MariaDB 10.11, Node.js 22, Playwright, Chrome headless, dan modul dekode PDF |

Rincian lengkap tiap kasus uji, bukti, dan perintah reproduksi ada di [testing.md](docs/testing.md). Status per kebutuhan FR/NFR ada di [requirements-traceability.md](docs/requirements-traceability.md).

### Batasan

MVP lokal berfungsi, tetapi belum memenuhi seluruh kebutuhan PRD. Status terbuka yang tercatat:

- **FR-004 reset kata sandi:** belum diimplementasikan karena tidak ada transport email. Pengguna yang sudah masuk tetap dapat mengganti kata sandi dari profil.
- **FR-050 pengiriman e-tiket lewat email:** belum diimplementasikan; e-tiket diunduh dari akun pelanggan.
- **FR-038 payment gateway:** baru parsial. Pembayaran memakai simulator lokal bertanda tangan HMAC, tanpa sandbox penyedia eksternal dan tanpa transaksi uang nyata.
- **NFR produksi:** HTTPS, pengukuran beban, ketersediaan 99%, backup terjadwal, dan uji peramban selain Chromium belum divalidasi. NFR tersebut ditandai parsial atau blocked di dokumen traceability.
- **Perangkat fisik:** kamera diuji dengan video sintetis; kamera fisik dan perangkat mobile nyata belum diuji.
- **Refund:** hanya mencatat refund simulasi dan tidak mengembalikan dana atau menjual ulang kapasitas secara otomatis.

Detail deployment dan batasan produksi ada di [deployment.md](docs/deployment.md).

## Struktur Direktori Proyek

```text
tiketin/
├── app/
│   ├── Commands/          # bookings:expire
│   ├── Config/            # Route, filter, database, dan konfigurasi TIKETIN
│   ├── Controllers/       # Katalog, auth, booking, pembayaran, validasi, laporan, pengelolaan
│   ├── Database/          # Migrasi skema dan DemoSeeder
│   ├── Filters/           # AuthFilter dan RoleFilter
│   ├── Helpers/           # Format Rupiah, tanggal, status, dan poster
│   ├── Models/            # TiketinStore dan EventCatalog
│   ├── Services/          # Booking, payment, tiket, QR, validasi, dan laporan
│   └── Views/             # Layout, partial, frontend, customer, management, officer, pdf
├── docs/                  # ERD, SQL, arsitektur, keamanan, traceability, pengujian, deployment
├── public/
│   ├── assets/            # CSS, JS, gambar demo, font, dan pustaka vendor lokal
│   └── uploads/events/    # Poster event yang diunggah
├── screenshots/           # 28 tangkapan layar aplikasi dan bukti teknis
├── tests/
│   ├── browser/           # workflow.cjs untuk pengujian end-to-end
│   ├── integration/       # BookingFlowTest dan worker proses bersamaan
│   ├── unit/              # HealthTest
│   └── database/, session/
├── writable/              # Log, cache, sesi, dan bukti pengujian lokal
├── .env.example
├── composer.json
├── composer.lock
├── phpunit.dist.xml
├── spark
└── README.md
```
