# Hasil pengujian Week 12

Pengujian dijalankan pada Windows dengan Chrome dan Playwright Core terhadap server CodeIgniter di `http://localhost:8082`. CRUD memakai MariaDB 10.4.32 pada `db_shopease`. Skenario hapus memakai data uji khusus. Akun uji, kategori uji, produk uji, dan unggahannya dibersihkan.

## Pengujian browser: 44 dari 44 lulus

| Kasus | Hasil yang diperiksa |
| --- | --- |
| TC-01, TC-02, TC-03 | Kategori dibuat, diperbarui tanpa mengubah ID, dan dihapus setelah kosong. |
| TC-04 | Penghapusan kategori berisi produk ditolak dengan pesan **Kategori masih memiliki produk.** |
| TC-05, TC-08, TC-09, TC-10 | Produk disimpan dengan harga desimal dan stok nol, diubah tanpa kehilangan gambar yang masih digunakan, dan dihapus bersama file dan baris gambar. Membatalkan konfirmasi tidak menghapus produk. |
| TC-06, TC-07, TC-11, TC-12, TC-13 | Kategori kosong atau tidak ditemukan, stok negatif, harga negatif, dan status ilegal ditolak. Pengujian tambahan menolak harga di luar presisi/rentang `DECIMAL(12,2)`. |
| TC-14, TC-15, TC-16, TC-17 | JPG, PNG, dan WebP tersimpan dalam satu kiriman. Gambar pertama menjadi utama dan ketiga file bisa dibuka. |
| TC-18, TC-19 | File teks dan PNG di atas 2 MB ditolak. Pengujian tambahan menolak kiriman lebih dari lima gambar. |
| TC-20 | Ketiga pratinjau dimuat di browser sebelum produk disimpan. |
| TC-21, TC-22, TC-23 | Operator mengubah gambar utama dan menghapus gambar satu per satu. File fisik ikut terhapus dan gambar yang tersisa menjadi utama. Etalase memakai gambar utama baru. |
| TC-24, TC-25, TC-26 | Pencarian menemukan kedua produk headphone, filter kategori dapat digabungkan, dan halaman kedua mempertahankan filter serta melanjutkan penomoran. |
| TC-27, TC-28, TC-29 | Stok tersimpan, pembaruan negatif ditolak, dan filter stok rendah/habis cocok dengan hitungan database. |
| TC-30 | Enam angka pada masing-masing dashboard Admin dan Operator cocok dengan hitungan SQL. |
| TC-31, TC-32, TC-33, TC-34, TC-35 | Tamu dialihkan ke login. Pelanggan menerima HTTP 403. Admin dan Operator dapat membuka Pengelolaan Produk. Operator tidak dapat membuka Dashboard Admin. |
| TC-36, TC-37 | POST tanpa CSRF ditolak dengan HTTP 403. ID produk yang tidak ditemukan menghasilkan HTTP 404. |
| TC-38, TC-39 | Produk baru muncul di etalase dengan galeri dan label stok habis. Setelah status diubah menjadi tidak tersedia, produk hilang dari pencarian dan detail publik. |
| TC-40, TC-41 | Form registrasi, login, dan logout berfungsi untuk akun uji; registrasi menetapkan peran pelanggan. |
| TC-42, TC-43 | Bagian beranda asli tampil dan gambar termuat. Empat halaman pengelolaan muat pada lebar 320, 390, 768, 1024, dan 1360 piksel; tabel dapat digeser dengan keyboard. |
| TC-44 | Git menunjukkan Week 10 dan 11 tidak berubah. Beranda dan login Admin Week 11 tetap berjalan pada port 8081 dengan database bersama. |

## Pemeriksaan database dan aplikasi

- `php spark migrate:status` mencatat `CreateUsers` pada batch 1, disusul `CreateCategories`, `CreateProducts`, dan `CreateProductImages` pada batch 2.
- MariaDB melaporkan `products → categories` dengan `DELETE RESTRICT` dan `product_images → products` dengan `DELETE CASCADE`. Kedua relasi memakai `UPDATE CASCADE`.
- Dua kali eksekusi `ProductSeeder` menghasilkan 6 kategori, 16 produk, dan 17 gambar. Lima akun sebelumnya tetap ada.
- `php spark routes` menampilkan rute publik, autentikasi, dashboard, dan pengelolaan. Perlindungan `auth:admin,operator` mencakup aksi manajemen; CSRF tetap aktif.
- PHPUnit: 5 tes, 7 asersi, semua lulus. Pemeriksaan sintaks 124 berkas PHP dan pemeriksaan JavaScript lulus.
- `tests/browser-smoke.cjs`: tautan beranda, katalog dan pengurutan harga, kontak, menu ponsel, serta respons 404 lulus.
- `tests/auth-browser.cjs`: 30 kasus regresi Week 11 lulus, termasuk validasi registrasi, pembatasan percobaan login, regenerasi sesi, verifikasi hash melalui database, CSRF, dan akses dashboard sesuai peran.

## Tangkapan layar

Lihat [`images/`](../images/). Beberapa contoh:

- [Beranda](../images/homepage.png), [katalog](../images/customer-catalog.png), [detail dengan galeri](../images/customer-product-detail.png)
- [Dashboard Admin](../images/admin-dashboard.png), [Dashboard Operator](../images/operator-dashboard.png), [akses ditolak](../images/unauthorized-access.png)
- [Daftar produk](../images/product-list.png), [pencarian](../images/product-search.png), [filter](../images/product-filter.png), [paginasi](../images/product-pagination.png), [tampilan ponsel](../images/product-management-mobile.png)
- [Kategori](../images/category-list.png), [penghapusan kategori ditolak](../images/category-delete-rejected.png)
- [Pratinjau](../images/image-preview.png), [galeri](../images/image-gallery.png), [gambar utama](../images/primary-image.png)
- [Stok rendah](../images/inventory-low-stock.png), [stok habis](../images/inventory-out-of-stock.png)
