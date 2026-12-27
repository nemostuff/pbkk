<?= $this->extend('layouts/portal') ?>
<?= $this->section('workspace') ?>
<p><?= esc($event['event_name']) ?> · <?= esc(tanggal($event['event_date'])) ?></p>
<section class="surface">
    <?php foreach ($quote['lines'] as $line): ?>
        <h2><?= esc($line['name']) ?> × <?= esc($line['quantity']) ?></h2>
        <p><?= esc(rupiah($line['price'])) ?> per tiket</p>
        <ul><?php foreach ($line['attendees'] as $person): ?><li><?= esc($person['name']) ?> · <?= esc($person['email']) ?></li><?php endforeach ?></ul>
    <?php endforeach ?>
    <?= view('partials/price', $quote) ?>
    <p>Setelah dikonfirmasi, tiket direservasi selama <?= esc($quote['minutes']) ?> menit.</p>
    <div class="actions">
        <form method="post" action="<?= site_url('customer/bookings') ?>">
            <?= csrf_field() ?><input type="hidden" name="checkout_token" value="<?= esc($nonce, 'attr') ?>">
            <button class="btn btn-primary">Buat pesanan</button>
        </form>
        <a class="btn btn-outline-primary" href="<?= site_url('customer/checkout/' . $event['slug']) ?>">Ubah pilihan</a>
    </div>
</section>
<?= $this->endSection() ?>
