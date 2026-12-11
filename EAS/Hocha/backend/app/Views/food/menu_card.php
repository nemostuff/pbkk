<div class="tea-card">
  <a class="tea-image" href="<?= site_url('menu/' . $item['id']) ?>">
    <img src="<?= esc(tea_photo($item), 'attr') ?>" alt="<?= esc($item['name'], 'attr') ?>" loading="lazy">
    <?php if (!$item['active']): ?><span class="stock-label">Habis</span><?php endif ?>
  </a>
  <div class="tea-body">
    <p class="tea-category"><?= esc($item['category']) ?></p>
    <h3><a href="<?= site_url('menu/' . $item['id']) ?>"><?= esc($item['name']) ?></a></h3>
    <p class="tea-description"><?= esc($item['description']) ?></p>
    <div class="tea-bottom">
      <strong><?= rupiah($item['price']) ?></strong>
      <?php if ($item['active'] && $orderable): ?>
        <form method="post" action="<?= site_url('keranjang/tambah/' . $item['id']) ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="kategori" value="<?= $selected ?? 0 ?>">
          <input type="hidden" name="q" value="<?= esc($search ?? '', 'attr') ?>">
          <input type="hidden" name="page" value="<?= $page ?? 1 ?>">
          <button type="submit" class="btn btn-add" aria-label="Tambah <?= esc($item['name'], 'attr') ?> ke keranjang">+</button>
        </form>
      <?php endif ?>
    </div>
  </div>
</div>
