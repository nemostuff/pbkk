<section class="menu-page" aria-labelledby="menu-title" id="menu">
  <?= view('food/flash') ?>
  <div class="container">
    <header class="catalog-heading">
      <div>
        <h1 id="menu-title">Menu Hōcha<span>.</span></h1>
        <p class="catalog-count mb-0"><?= service('pager')->getTotal() ?> pilihan<?= $search !== '' ? ' untuk “' . esc($search) . '”' : '' ?></p>
      </div>
      <form class="search" action="<?= site_url('menu') ?>#menu" method="get" role="search">
        <?php if ($selected): ?><input type="hidden" name="kategori" value="<?= $selected ?>"><?php endif ?>
        <label for="search" class="visually-hidden">Cari minuman atau dessert</label>
        <input id="search" name="q" type="search" maxlength="80" value="<?= esc($search) ?>" placeholder="Cari minuman atau dessert">
        <button type="submit" aria-label="Cari">⌕</button>
      </form>
    </header>
    <div class="category-list" aria-label="Filter kategori">
      <?php foreach (array_merge([['id' => 0, 'name' => 'Semua menu']], $categories) as $option): ?>
        <?php $params = http_build_query(array_filter(['kategori' => $option['id'], 'q' => $search])); ?>
        <a class="category-chip <?= $selected === (int) $option['id'] ? 'selected' : '' ?>" href="<?= esc(site_url('menu') . ($params ? '?' . $params : '') . '#menu', 'attr') ?>" <?= $selected === (int) $option['id'] ? 'aria-current="true"' : '' ?>><?= esc($option['name']) ?></a>
      <?php endforeach ?>
    </div>
    <?php if (!$items): ?><div class="surface empty">Tidak ada menu yang cocok.</div><?php endif ?>
    <div class="row g-3 g-lg-4 menu-grid">
      <?php foreach ($items as $item): ?>
        <article class="col-sm-6 col-lg-4">
          <?= view('food/menu_card', ['item' => $item, 'orderable' => !$admin, 'selected' => $selected, 'search' => $search, 'page' => service('pager')->getCurrentPage()]) ?>
        </article>
      <?php endforeach ?>
    </div>
    <?= view('food/pager', ['fragment' => 'menu']) ?>
  </div>
</section>
