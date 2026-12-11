<div class="container page-space">
  <a class="back-link" href="<?= site_url($admin ? 'admin/pesanan' : 'pesanan') ?>">← Daftar pesanan</a>
  <div class="heading-split"><h1>Pesanan <?= order_code($order['id']) ?></h1><span class="status-pill <?= esc($order['status'], 'attr') ?>"><?= esc(status_label($order['status'])) ?></span></div>
  <div class="row g-4">
    <section class="col-lg-7">
      <div class="surface stack">
        <h2>Rincian pesanan</h2>
        <?php foreach ($items as $item): ?>
          <div class="summary-line"><div><strong><?= esc($item['item_name']) ?></strong><small><?= $item['quantity'] ?> × <?= rupiah($item['unit_price']) ?></small></div><strong><?= rupiah($item['unit_price'] * $item['quantity']) ?></strong></div>
        <?php endforeach ?>
        <div class="summary-line"><span>Subtotal</span><strong><?= rupiah($order['subtotal']) ?></strong></div>
        <div class="summary-line"><span>Ongkos kirim</span><strong><?= rupiah($order['delivery_fee']) ?></strong></div>
        <div class="summary-line total"><span>Total</span><strong><?= rupiah($order['total']) ?></strong></div>
        <div class="summary-line"><span>Pembayaran</span><strong><?= $order['paid_at'] ? 'Terbayar' : 'Belum dibayar' ?></strong></div>
        <?php if (!$admin && $order['status'] === 'pending' && !$order['paid_at']): ?><a class="btn btn-primary" href="<?= site_url('pesanan/' . $order['id'] . '/bayar') ?>">Buka pembayaran QR</a><?php endif ?>
      </div>
    </section>
    <section class="col-lg-5">
      <div class="surface stack">
        <h2><?= esc(\App\Libraries\Orders::FULFILLMENT_LABELS[$order['fulfillment']]) ?></h2>
        <p class="mb-0"><?= esc($order['recipient']) ?><br><?= esc($order['phone']) ?><?php if ($order['address']): ?><br><?= esc($order['address']) ?><?php endif ?></p>
        <?php if ($order['notes']): ?><p class="mb-0">Catatan: <?= esc($order['notes']) ?></p><?php endif ?>
        <h2>Riwayat status</h2>
        <ol class="timeline">
          <?php foreach ($history as $event): ?><li><strong><?= esc(status_label($event['status'])) ?></strong><small><?= tea_date($event['created_at']) ?></small></li><?php endforeach ?>
        </ol>
        <?php $next = \App\Libraries\Orders::NEXT[$order['status']][0] ?? null; ?>
        <?php if ($admin && $next && $order['paid_at']): ?>
          <form method="post" action="<?= site_url('admin/pesanan/' . $order['id'] . '/status') ?>">
            <?= csrf_field() ?><button class="btn btn-primary" type="submit" name="status" value="<?= $next ?>"><?= $next === 'preparing' ? 'Proses pesanan' : 'Tandai selesai' ?></button>
          </form>
        <?php elseif ($admin && $next): ?><p class="muted">Menunggu pembayaran pelanggan.</p>
        <?php elseif (!$admin && $order['status'] === 'pending'): ?>
          <form method="post" action="<?= site_url('pesanan/' . $order['id'] . '/batal') ?>" data-confirm="Batalkan pesanan ini?">
            <?= csrf_field() ?><button class="btn btn-outline danger" type="submit">Batalkan pesanan</button>
          </form>
        <?php endif ?>
      </div>
    </section>
  </div>
</div>
