<?= $this->extend('layouts/site') ?>
<?= $this->section('main') ?>
<?php
$role = session('role');
$navigation = match ($role) {
    'customer' => ['dashboard' => 'Ringkasan', 'bookings' => 'Pesanan', 'tickets' => 'Tiket Saya', 'profile' => 'Profil'],
    'officer' => ['dashboard' => 'Event Penugasan', 'scanner' => 'Pemindai QR', 'check-ins' => 'Riwayat Check-in'],
    default => ['dashboard' => 'Dashboard']
        + ($role === 'admin' ? ['users' => 'Pengguna', 'event-categories' => 'Kategori Event'] : [])
        + ['events' => 'Event', 'ticket-categories' => 'Kategori Tiket', 'bookings' => 'Pemesanan',
            'payments' => 'Pembayaran', 'participants' => $role === 'admin' ? 'E-Tiket' : 'Peserta',
            'scanner' => 'Validasi Tiket', 'check-ins' => 'Riwayat Check-in', 'reports' => 'Laporan']
        + ($role === 'admin' ? ['settings' => 'Pengaturan'] : []),
};
$active = explode('/', uri_string())[1] ?? '';
?>
<div class="frame portal">
    <aside class="workspace-nav">
        <p class="eyeline"><?= esc(match ($role) {
            'admin' => 'Super Admin', 'organizer' => 'Penyelenggara', 'officer' => 'Petugas Tiket', default => 'Akun Pelanggan',
        }) ?></p>
        <nav aria-label="Menu portal">
            <?php foreach ($navigation as $link => $label): ?>
                <a href="<?= site_url("$role/$link") ?>" <?= $active === $link ? 'aria-current="page"' : '' ?>><?= esc($label) ?></a>
            <?php endforeach ?>
        </nav>
    </aside>
    <section class="workspace">
        <h1><?= esc($title) ?></h1>
        <?= $this->renderSection('workspace') ?>
    </section>
</div>
<?= $this->endSection() ?>
