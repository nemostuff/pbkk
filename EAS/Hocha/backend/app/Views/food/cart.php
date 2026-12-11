<div class="container page-space">
  <a class="back-link" href="<?= site_url('menu') ?>">← Kembali ke menu</a>
  <h1>Keranjang</h1>
  <?php if (!$rows && !$deleted): ?>
    <div class="surface empty"><h2>Keranjang masih kosong</h2><a class="btn btn-primary mt-3" href="<?= site_url('menu') ?>">Lihat menu</a></div>
  <?php else: ?>
    <div class="row g-4 align-items-start">
      <section class="col-lg-7">
        <form class="surface stack" method="post" action="<?= site_url('keranjang/ubah') ?>">
          <?= csrf_field() ?>
          <h2>Pesanan Anda</h2>
          <?php foreach ($rows as $row): ?>
            <div class="cart-row">
              <img src="<?= esc(tea_photo($row), 'attr') ?>" alt="">
              <div><strong><?= esc($row['name']) ?></strong><small><?= $row['active'] ? rupiah($row['price']) . ' / item' : 'Sedang habis' ?></small></div>
              <input type="number" class="form-control quantity" min="0" max="20" name="quantity[<?= $row['id'] ?>]" value="<?= $row['quantity'] ?>" aria-label="Jumlah <?= esc($row['name'], 'attr') ?>">
              <strong><?= rupiah($row['line_total']) ?></strong>
              <button type="submit" class="btn btn-text danger" name="remove" value="<?= $row['id'] ?>" formnovalidate aria-label="Hapus <?= esc($row['name'], 'attr') ?>">×</button>
            </div>
          <?php endforeach ?>
          <?php foreach ($deleted as $id => $quantity): ?><p>Menu sudah dihapus. <button type="submit" class="btn btn-outline" name="remove" value="<?= $id ?>" formnovalidate>Hapus dari keranjang</button></p><?php endforeach ?>
          <?php if ($rows): ?><button type="submit" class="btn btn-outline align-self-start">Perbarui jumlah</button><?php endif ?>
        </form>
      </section>
      <section class="col-lg-5">
        <div class="surface">
          <h2>Ringkasan</h2>
          <div class="summary-line"><span>Subtotal</span><strong><?= rupiah($subtotal) ?></strong></div>
          <?php if ($unavailable): ?>
            <p>Hapus menu yang sudah habis atau tidak tersedia sebelum checkout.</p>
          <?php elseif (!$account): ?>
            <a class="btn btn-primary w-100 mt-2" href="<?= site_url('masuk') ?>">Masuk untuk checkout</a>
          <?php elseif (!$admin): ?>
            <?php $deliveryFee = \App\Libraries\Orders::DELIVERY_FEE; ?>
            <form class="stack" method="post" action="<?= site_url('checkout') ?>" data-checkout data-subtotal="<?= $subtotal ?>" data-delivery-fee="<?= $deliveryFee ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="shown_subtotal" value="<?= $subtotal ?>">
              <?php $delivery = old('fulfillment', 'pickup') === 'delivery'; ?>
              <fieldset class="fulfillment-options">
                <legend>Cara menerima pesanan</legend>
                <div class="fulfillment-choice">
                  <label><input name="fulfillment" type="radio" value="pickup" <?= !$delivery ? 'checked' : '' ?>> <span><strong>Ambil sendiri</strong><small>Pickup di gerai</small></span></label>
                  <label><input name="fulfillment" type="radio" value="delivery" <?= $delivery ? 'checked' : '' ?>> <span><strong>Ojek online</strong><small>Diantar ke alamat tujuan · <?= rupiah($deliveryFee) ?></small></span></label>
                </div>
              </fieldset>
              <label>Nama penerima<input class="form-control" name="recipient" value="<?= old('recipient', $account['name']) ?>" required maxlength="80"></label>
              <label>Nomor telepon<input type="tel" class="form-control" name="phone" value="<?= old('phone', $account['phone'] ?? '') ?>" required maxlength="16"></label>
              <label data-address>Alamat antar<textarea class="form-control" name="address" maxlength="255" minlength="10"><?= old('address', $account['address'] ?? '') ?></textarea></label>
              <label>Catatan <span class="muted">(opsional)</span><textarea class="form-control" name="notes" placeholder="Misalnya, es sedikit" maxlength="250"><?= old('notes') ?></textarea></label>
              <div class="summary-line total"><span>Total</span><strong data-checkout-total><?= rupiah($subtotal + ($delivery ? $deliveryFee : 0)) ?></strong></div>
              <button class="btn btn-primary" type="submit">Buat pesanan</button>
            </form>
          <?php endif ?>
        </div>
      </section>
    </div>
  <?php endif ?>
</div>
