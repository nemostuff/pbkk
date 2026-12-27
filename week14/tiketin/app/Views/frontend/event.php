<?= $this->extend('layouts/site') ?>
<?= $this->section('main') ?>
<div class="frame section-space">
    <p><a href="<?= site_url('events') ?>">Kembali ke katalog</a></p>
    <div class="detail-grid">
        <img class="detail-poster" src="<?= esc(poster($event['poster']), 'attr') ?>" alt="" width="720" height="415">
        <section>
            <p class="eyeline"><?= esc($event['category_name']) ?></p>
            <h1><?= esc($event['event_name']) ?></h1>
            <p>Oleh <?= esc($event['organizer_name']) ?></p>
            <p><i class="bi bi-calendar3" aria-hidden="true"></i> <?= esc(tanggal($event['event_date'])) ?> · <?= esc(substr($event['start_time'], 0, 5)) ?>–<?= esc(substr($event['end_time'], 0, 5)) ?> WIB</p>
            <p><i class="bi bi-geo-alt" aria-hidden="true"></i> <strong><?= esc($event['venue']) ?></strong><br><?= esc($event['address']) ?></p>
            <p class="preserve"><?= esc($event['description']) ?></p>
        </section>
    </div>
    <section class="section-space">
        <h2>Kategori tiket</h2>
        <?php $canBook = false; $eventEnded = $event['event_date'] . ' ' . $event['start_time'] <= date('Y-m-d H:i:s'); ?>
        <?php if (!$tickets): ?><p class="empty">Penyelenggara belum membuka kategori tiket.</p><?php endif ?>
        <div class="event-grid">
            <?php foreach ($tickets as $ticket): ?>
                <?php
                $availability = \App\Services\BookingService::availability($ticket, date('Y-m-d H:i:s'), $eventEnded);
                $canBook = $canBook || $availability === 'Tiket Tersedia';
                ?>
                <article class="surface ticket-edge">
                    <p class="eyeline"><?= esc($availability) ?></p>
                    <h3><?= esc($ticket['ticket_name']) ?> · <?= esc(rupiah($ticket['price'])) ?></h3>
                    <p>Sisa <?= esc(\App\Services\BookingService::remaining($ticket)) ?> · Maks. <?= esc($ticket['max_per_order']) ?> per pesanan</p>
                    <small><?= esc(tanggal($ticket['sale_start'], true)) ?> sampai <?= esc(tanggal($ticket['sale_end'], true)) ?> WIB</small>
                </article>
            <?php endforeach ?>
        </div>
        <?php if ($canBook && (!session('role') || session('role') === 'customer')): ?>
            <a class="btn btn-primary mt-4" href="<?= site_url('customer/checkout/' . $event['slug']) ?>">Pilih tiket</a>
        <?php endif ?>
    </section>
</div>
<?= $this->endSection() ?>
