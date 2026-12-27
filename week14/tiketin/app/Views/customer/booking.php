<?= $this->extend('layouts/portal') ?>
<?= $this->section('workspace') ?>
<div class="detail-grid booking-grid">
    <section class="surface">
        <p class="eyeline"><?= esc($booking['booking_code']) ?></p>
        <h2><?= esc($booking['event_name']) ?></h2>
        <p><?= esc(tanggal($booking['event_date'])) ?> · <?= esc($booking['venue']) ?></p>
        <p><span class="status"><?= esc(status_label($booking['status'])) ?></span></p>
        <ul><?php foreach ($items as $item): ?>
            <li><?= esc($item['ticket_name']) ?> × <?= esc($item['quantity']) ?> · <?= esc(rupiah($item['unit_price'])) ?> per tiket</li>
        <?php endforeach ?></ul>
        <?= view('partials/price', ['subtotal' => $booking['subtotal'], 'fee' => $booking['admin_fee'], 'total' => $booking['total_amount'], 'discount' => $booking['discount']]) ?>
    </section>
    <section class="surface">
        <h2>Pembayaran</h2>
        <p>Tenggat: <strong><?= esc(tanggal($booking['expired_at'], true)) ?> WIB</strong></p>
        <?php if (!$payments): ?><p>Belum ada percobaan pembayaran.</p><?php endif ?>
        <?php foreach ($payments as $payment): ?>
            <article class="payment-row">
                <strong><?= esc(\App\Services\PaymentService::METHODS[$payment['payment_method']]) ?> · <?= esc(status_label($payment['payment_status'])) ?></strong>
                <p><?= esc($payment['payment_reference']) ?> · <?= esc(rupiah($payment['amount'])) ?></p>
                <?php if ($payment['paid_at']): ?><p>Diverifikasi: <?= esc(tanggal($payment['paid_at'], true)) ?> WIB</p><?php endif ?>
                <?php if ($payment['settled_booking_id']): ?><a href="<?= site_url('customer/bookings/' . $booking['booking_code'] . '/receipt') ?>">Unduh bukti transaksi</a><?php endif ?>
                <?php if ($payment['reconciliation'] && $payment['reconciliation'] !== 'refund_recorded'): ?><p>Pembayaran dalam peninjauan penyelenggara.</p><?php endif ?>
            </article>
        <?php endforeach ?>
        <?php if ($booking['status'] === 'Pending'): ?>
            <?php if ($simulation): ?>
                <p class="notice">Mode simulasi. Pembayaran diverifikasi oleh penyelenggara; tidak ada uang yang dipindahkan.</p>
                <form method="post" class="form-stack" action="<?= site_url('customer/payments') ?>">
                    <?= csrf_field() ?><input type="hidden" name="booking_code" value="<?= esc($booking['booking_code'], 'attr') ?>">
                    <label>Metode pembayaran<select class="form-select" name="method">
                        <?php foreach (\App\Services\PaymentService::METHODS as $key => $label): ?><option value="<?= esc($key, 'attr') ?>"><?= esc($label) ?></option><?php endforeach ?>
                    </select></label>
                    <button class="btn btn-primary">Buat pembayaran simulasi</button>
                </form>
            <?php else: ?><p class="notice">Pembayaran online belum tersedia.</p><?php endif ?>
            <form class="mt-3" action="<?= site_url('customer/bookings/' . $booking['booking_code'] . '/cancel') ?>" method="post" data-confirm="Batalkan pesanan dan lepas reservasi tiket?">
                <?= csrf_field() ?><button class="btn btn-outline-danger">Batalkan pesanan</button>
            </form>
        <?php endif ?>
    </section>
</div>
<?php if ($tickets): ?>
    <section class="surface mt-4">
        <h2>Tiket yang diterbitkan</h2>
        <ul><?php foreach ($tickets as $ticket): ?><li><?= esc($ticket['attendee_name']) ?> · <?= esc($ticket['ticket_name']) ?> ·
            <a href="<?= site_url('customer/tickets/' . $ticket['ticket_code'] . '/pdf') ?>">Unduh PDF</a></li><?php endforeach ?></ul>
        <a href="<?= site_url('customer/tickets') ?>">Lihat QR di Tiket Saya</a>
    </section>
<?php endif ?>
<?= $this->endSection() ?>
