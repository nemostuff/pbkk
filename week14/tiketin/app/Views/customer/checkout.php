<?= $this->extend('layouts/portal') ?>
<?= $this->section('workspace') ?>
<p><a href="<?= site_url('events/' . $event['slug']) ?>"><?= esc($event['event_name']) ?></a> · <?= esc(tanggal($event['event_date'])) ?></p>
<noscript><p class="notice notice-error">Aktifkan JavaScript untuk menampilkan kolom data peserta.</p></noscript>
<form method="post" class="form-stack" action="<?= site_url('customer/checkout/' . $event['slug']) ?>" data-checkout>
    <?= csrf_field() ?>
    <?php $bookable = false; ?>
    <?php foreach ($tickets as $ticket): ?>
        <?php
        $id = (int) $ticket['id'];
        $status = \App\Services\BookingService::availability($ticket, date('Y-m-d H:i:s'), $event['event_date'] . ' ' . $event['start_time'] <= date('Y-m-d H:i:s'));
        $max = $status === 'Tiket Tersedia' ? min($ticket['max_per_order'], \App\Services\BookingService::remaining($ticket)) : 0;
        $bookable = $bookable || $max > 0;
        ?>
        <fieldset class="surface ticket-line">
            <legend><?= esc($ticket['ticket_name']) ?> · <?= esc(rupiah($ticket['price'])) ?></legend>
            <p><?= esc($status) ?></p>
            <?php if ($max): ?>
                <label class="quantity-label">Jumlah tiket <?= esc($ticket['ticket_name']) ?> (maks. <?= esc($max) ?>)
                    <input class="form-control" type="number" name="quantity[<?= $id ?>]" value="0" min="0" max="<?= $max ?>" step="1" data-ticket="<?= $id ?>">
                </label>
                <div class="attendee-list" data-attendees="<?= $id ?>"></div>
            <?php endif ?>
        </fieldset>
    <?php endforeach ?>
    <?php if ($bookable): ?><button class="btn btn-primary">Tinjau Pesanan</button><?php else: ?><p class="empty">Tidak ada tiket yang dapat dipesan untuk event ini.</p><?php endif ?>
</form>
<template id="attendee-template">
    <fieldset class="attendee">
        <legend></legend>
        <label>Nama lengkap<input class="form-control" maxlength="120" required></label>
        <label>Email<input class="form-control" type="email" maxlength="190" required></label>
    </fieldset>
</template>
<?= $this->endSection() ?>
