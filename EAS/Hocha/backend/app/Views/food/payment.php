<div class="container page-space narrow">
  <section class="surface payment-card">
    <p class="eyebrow"><span></span> <?= order_code($order['id']) ?></p>
    <h1>Pembayaran QR</h1>
    <p class="payment-total"><?= rupiah($order['total']) ?></p>
    <div class="qr-frame" data-qr="<?= esc('HOCHA-DEMO:' . order_code($order['id']) . ':' . $order['total'], 'attr') ?>" aria-label="Kode QR Hōcha"></div>
    <p>QR demo. Konfirmasi hanya memperbarui status pembayaran pesanan.</p>
    <p class="muted" role="status" data-payment-status>Menyiapkan pembayaran…</p>
    <form method="post" action="<?= site_url('pesanan/' . $order['id'] . '/bayar') ?>" data-payment>
      <?= csrf_field() ?>
      <button class="btn btn-outline" type="submit">Konfirmasi sekarang</button>
    </form>
  </section>
</div>
