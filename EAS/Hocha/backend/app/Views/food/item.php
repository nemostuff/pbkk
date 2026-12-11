<div class="container page-space">
  <a class="back-link" href="<?= site_url('menu') ?>">← Kembali ke menu</a>
  <div class="detail-product">
    <img src="<?= esc(tea_photo($item), 'attr') ?>" alt="<?= esc($item['name'], 'attr') ?>">
    <div><p class="eyebrow"><span></span> <?= esc($item['category']) ?></p>
      <h1><?= esc($item['name']) ?></h1><p><?= esc($item['description']) ?></p>
      <p class="product-price"><?= rupiah($item['price']) ?></p>
      <?php if (!$item['active']): ?><span class="status-pill cancelled">Stok habis</span>
      <?php elseif (!$admin): ?>
        <form method="post" action="<?= site_url('keranjang/tambah/' . $item['id']) ?>">
          <?= csrf_field() ?><button class="btn btn-primary" type="submit">Tambah ke keranjang</button>
        </form>
      <?php endif ?>
    </div>
  </div>
</div>
