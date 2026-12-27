<?= $this->extend('layouts/site') ?>
<?= $this->section('main') ?>
<section class="frame section-space">
    <h1>Ketentuan dan privasi demo</h1>
    <div class="surface">
        <p>TIKETIN adalah proyek kuis. Event dengan label demo bersifat fiktif dan tiketnya tidak berlaku untuk masuk ke acara nyata. Pembayaran simulasi tidak memindahkan uang. Gunakan nama dan email fiktif saat mencoba aplikasi.</p>
        <h2>Data yang disimpan</h2>
        <p>Aplikasi menyimpan nama, email, telepon jika diisi, dan catatan pesanan. Data peserta dipakai untuk membuat e-tiket dan mencatat kehadiran. Sesi menggunakan kuki dan perubahan penting dapat tercatat bersama alamat IP.</p>
        <h2>Siapa yang dapat melihat data</h2>
        <p>Pelanggan melihat pesanan dan tiket miliknya. Admin dan penyelenggara melihat data transaksi sesuai kewenangan. Petugas melihat informasi check-in pada event penugasannya.</p>
    </div>
</section>
<?= $this->endSection() ?>
