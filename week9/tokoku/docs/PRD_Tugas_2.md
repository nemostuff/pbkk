# PRD — Tugas 2: Implementasi Praktikum Berdasarkan Playlist Dosen

## 1. Mandat agent
Bertindak sebagai execution agent, bukan sekadar pemberi tutorial. Pelajari referensi, identifikasi tugas, siapkan lingkungan, instal aplikasi yang diperlukan jika belum tersedia, buka aplikasi, kerjakan proyek, jalankan pengujian, dan simpan hasil nyata. Gunakan workspace `tokoku/` yang terpisah. Jangan berhenti setelah memberikan rencana.

## 2. Sumber utama dan status
- Playlist: https://www.youtube.com/playlist?list=PLce3Eyp7oY98Kfzlhi25W1fEhcd36SXCY
- Video awal yang diberikan: https://www.youtube.com/watch?v=3v5fOQWUiuA&list=PLce3Eyp7oY98Kfzlhi25W1fEhcd36SXCY
- Judul, isi video, aplikasi, dan ketentuan spesifik belum terverifikasi saat PRD dibuat. Jangan mengasumsikan bahwa tugas ini menggunakan aplikasi tertentu. Playlist ini adalah sumber utama; jangan mencampur materi tugas lain.

## 3. Discovery wajib sebelum implementasi
1. Buka playlist melalui browser atau browser automation yang tersedia. Inventaris seluruh video beserta urutan, judul, URL, deskripsi, dan durasi jika tersedia.
2. Baca transkrip/caption resmi jika tersedia; periksa demonstrasi visual terutama ketika pengaturan aplikasi tidak dijelaskan secara lisan. Gunakan metadata atau alat seperti yt-dlp untuk metadata/caption yang dapat diakses secara sah jika diperlukan. Jangan mengakali pembatasan akses.
3. Periksa file instruksi dosen atau aset yang tersedia di workspace. Bedakan langkah tutorial, contoh, latihan, dan tugas yang benar-benar harus dikumpulkan. Catat konflik antar sumber.
4. Buat `requirements.md` berisi judul tugas aktual, tujuan, aplikasi/versi, input, langkah, parameter, output, format pengumpulan, dan bukti sumber berupa URL + timestamp. Tandai fakta yang belum diketahui. Jika hanya sebagian sumber bisa diakses, lanjutkan bagian terverifikasi dan laporkan sisanya; jika inti tugas tidak bisa diketahui, jangan mengarang proyek.

## 4. Persiapan lingkungan dan instalasi
- Deteksi OS, arsitektur, shell, akses jaringan, ruang penyimpanan, dan kemampuan GUI. Mendukung Windows 11 maupun Linux; jangan memilih perintah sebelum mendeteksi OS.
- Periksa aplikasi dan dependency yang ditemukan di tahap discovery, termasuk instalasi yang tidak ada di PATH. Gunakan versi yang sesuai tutorial atau versi kompatibel yang tersedia; catat perbedaannya.
- Windows: prioritaskan installer resmi atau `winget` setelah memverifikasi ID paket/penerbit. Linux: gunakan package manager distro atau distribusi resmi vendor. Gunakan virtual environment untuk dependency proyek bila relevan.
- Unduh dan jalankan instalasi yang diperlukan, bukan hanya memberikan tautan. Verifikasi sumber, checksum/signature bila tersedia, dan jangan menonaktifkan keamanan. Jangan membeli lisensi, memasukkan kredensial, atau melewati prompt persetujuan OS; minta intervensi hanya jika benar-benar diperlukan.
- Verifikasi instalasi dengan versi atau uji startup. Buka aplikasi sebenarnya dengan launcher/CLI/GUI automation yang tersedia. Jika GUI tidak bisa dikendalikan, gunakan CLI/API resmi bila menghasilkan proyek yang kompatibel; jelaskan batasannya, jangan mengaku sudah membuka GUI.
- Simpan perintah, versi, hasil instalasi, serta kendala ke `setup-log.md`. Jangan menghapus aplikasi atau data pengguna yang sudah ada.

## 5. Implementasi
- Ikuti tahapan yang telah diverifikasi di `requirements.md` secara berurutan; pertahankan pengaturan wajib, nama file/objek, parameter, dan metode sesuai dosen.
- Buat file proyek native yang dapat dibuka dan diedit di aplikasi yang diminta, beserta aset dan source code jika relevan. Gunakan path relatif jika memungkinkan.
- Jika langkah GUI dapat diotomasi, lakukan dengan fasilitas yang tersedia. Jika aplikasi mendukung script atau import resmi, gunakan untuk mempercepat pekerjaan tanpa mengubah tujuan praktikum.
- Simpan proyek setiap milestone. Hindari perubahan di luar workspace kecuali instalasi yang diperlukan.
- Jika tutorial meminta beberapa contoh atau skenario, implementasikan semuanya yang merupakan bagian tugas, dengan penamaan yang jelas.

## 6. Pengujian dan bukti
- Buka kembali proyek yang disimpan di aplikasi yang sesuai, jalankan/preview/simulasikan sesuai tugas, dan pastikan hasil benar-benar muncul.
- Bandingkan output dengan contoh atau kriteria dosen. Uji setiap skenario wajib; catat expected vs actual, status PASS/FAIL/BLOCKED, dan cara mereproduksi.
- Perbaiki error yang ditemukan dan ulangi pengujian. Ambil screenshot asli dari aplikasi/output aktual apabila memungkinkan; jangan membuat bukti palsu atau mengklaim tes yang tidak dijalankan.
- Catat hasil pada `validation.md`. Jika perlu laporan, ikuti format dosen; jika tidak ditentukan, buat dokumentasi ringkas berbahasa Indonesia.

## 7. Deliverables
```text
tugas-2/
  requirements.md
  setup-log.md
  project/          # file native, source, dan aset sesuai tugas
  output/           # hasil run/export sesuai instruksi
  evidence/         # screenshot asli jika tersedia
  validation.md
  README.md         # cara membuka, menjalankan, dan hasil
```
Jika dosen menetapkan struktur atau format tertentu, utamakan ketentuan tersebut. Jangan membuat file dummy untuk menggantikan hasil yang belum ada.

## 8. Definition of done
- [ ] Isi referensi dan scope tugas terverifikasi.
- [ ] Aplikasi/dependency yang diperlukan terpasang dan diuji.
- [ ] Aplikasi dibuka atau alternatif resmi yang setara dijelaskan.
- [ ] Seluruh pekerjaan wajib selesai dalam file proyek native.
- [ ] Proyek dapat dibuka kembali dan menghasilkan output yang diminta.
- [ ] Hasil uji dan bukti aktual terdokumentasi.
- [ ] Format pengumpulan sesuai instruksi yang diketahui.

## 9. Instruksi akhir
Kerjakan sekarang secara bertahap tanpa meminta persetujuan untuk langkah rutin yang sudah diotorisasi. Gunakan akses terminal, filesystem, browser, dan desktop yang benar-benar tersedia. Jangan menyatakan selesai jika kriteria belum terpenuhi. Pada akhir eksekusi berikan ringkasan tugas aktual, aplikasi yang digunakan, status setiap kriteria, lokasi file hasil, cara membuka proyek, dan blocker yang memerlukan bantuan pengguna. Jangan mengunggah atau mengumpulkan tugas ke LMS tanpa permintaan terpisah.
