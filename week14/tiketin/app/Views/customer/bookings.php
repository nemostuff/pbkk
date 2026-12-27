<?= $this->extend('layouts/portal') ?>
<?= $this->section('workspace') ?>
<?php if ($dashboard): ?>
    <p>Halo, <?= esc(session('display_name')) ?>. Lihat jadwal dan lanjutkan pembayaran dari sini.</p>
    <div class="metric-grid">
        <?php foreach (['Pending' => 'Menunggu pembayaran', 'Paid' => 'Pesanan lunas'] as $status => $label): ?>
            <article class="surface metric"><span><?= esc($label) ?></span><strong><?= count(array_filter($bookings, static fn ($row) => $row['status'] === $status)) ?></strong></article>
        <?php endforeach ?>
    </div>
    <h2 class="mt-4">Event yang akan kamu hadiri</h2>
    <?php $upcoming = array_filter($bookings, static fn ($row) => $row['status'] === 'Paid' && $row['event_date'] >= date('Y-m-d')); ?>
    <?php if ($upcoming): ?>
        <ul><?php foreach ($upcoming as $row): ?>
            <li><a href="<?= site_url('customer/bookings/' . $row['booking_code']) ?>"><?= esc($row['event_name']) ?></a> · <?= esc(tanggal($row['event_date'])) ?></li>
        <?php endforeach ?></ul>
    <?php else: ?><p>Belum ada event dengan pesanan lunas.</p><?php endif ?>
    <h2>Riwayat pesanan</h2>
<?php endif ?>
<?php if (!$bookings): ?>
    <div class="empty"><p>Riwayat pesananmu masih kosong.</p><a class="btn btn-primary" href="<?= site_url('events') ?>">Cari event</a></div>
<?php endif ?>
<div class="list-stack">
    <?php foreach ($bookings as $row): ?>
        <article class="surface order-row">
            <div><p class="eyeline"><?= esc($row['booking_code']) ?></p><h3><?= esc($row['event_name']) ?></h3>
                <span><?= esc(tanggal($row['event_date'])) ?> · <?= esc($row['venue']) ?></span></div>
            <div><span class="status"><?= esc(status_label($row['status'])) ?></span><p><?= esc(rupiah($row['total_amount'])) ?></p></div>
            <a class="btn btn-outline-primary" href="<?= site_url('customer/bookings/' . $row['booking_code']) ?>">Detail pesanan</a>
        </article>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
