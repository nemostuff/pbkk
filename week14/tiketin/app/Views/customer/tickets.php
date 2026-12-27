<?= $this->extend('layouts/portal') ?>
<?= $this->section('workspace') ?>
<?php if (!$tickets): ?><div class="empty"><p>Tiket akan muncul di sini setelah pembayaran terverifikasi.</p><a href="<?= site_url('customer/bookings') ?>">Lihat pesanan</a></div><?php endif ?>
<div class="list-stack">
    <?php foreach ($tickets as $ticket): ?>
        <article class="surface ticket-edge issued-ticket">
            <img class="ticket-poster" alt="" src="<?= esc(poster($ticket['poster']), 'attr') ?>" width="220" height="130" loading="lazy">
            <div>
                <p class="eyeline"><?= esc($ticket['ticket_name']) ?> · <?= esc(status_label($ticket['status'])) ?></p>
                <h2><?= esc($ticket['event_name']) ?></h2>
                <p><?= esc(tanggal($ticket['event_date'])) ?> · <?= esc($ticket['attendee_name']) ?><br>
                    <?= esc($ticket['ticket_code']) ?> · <a href="<?= site_url('customer/bookings/' . $ticket['booking_code']) ?>"><?= esc($ticket['booking_code']) ?></a></p>
                <a class="btn btn-primary" href="<?= site_url('customer/tickets/' . $ticket['ticket_code'] . '/pdf') ?>">Unduh PDF</a>
            </div>
            <img alt="Kode QR untuk check-in" src="<?= esc($qr->image($ticket['qr_token']), 'attr') ?>" width="140" height="140">
        </article>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
