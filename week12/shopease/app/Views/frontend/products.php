<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="store-container page-space">
    <header class="page-intro">
        <p class="eyebrow">Etalase ShopEase</p>
        <h1><?= $selectedCategory === '' ? 'Katalog Produk' : esc($title) ?></h1>
        <p>Bandingkan harga dan periksa stok sebelum membuka detail produk.</p>
    </header>
    <form class="catalog-filters" action="<?= esc(site_url('products'), 'attr') ?>" method="get" aria-label="Filter katalog">
        <div>
            <label for="catalog-query">Nama produk</label>
            <input type="search" name="q" id="catalog-query" value="<?= esc($search, 'attr') ?>" maxlength="100" placeholder="Contoh: headphone">
        </div>
        <div>
            <label for="catalog-category">Kategori</label>
            <select name="category" id="catalog-category">
                <option value="">Semua kategori</option>
                <?php foreach ($categories as $slug => $category): ?>
                    <option value="<?= esc($slug, 'attr') ?>"<?= $selectedCategory === (string) $slug ? ' selected' : '' ?>><?= esc($category['name']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div>
            <label for="catalog-sort">Urutkan</label>
            <select name="sort" id="catalog-sort">
                <?php foreach ($sortOptions as $value => $label): ?>
                    <option value="<?= esc($value, 'attr') ?>"<?= $sort === $value ? ' selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <button type="submit" class="button button-primary">Terapkan</button>
    </form>
    <div class="section-head catalog-results">
        <h2><?= esc($pager->getTotal()) ?> produk</h2>
        <?php if ($search !== '' || $selectedCategory !== '' || $sort !== 'latest'): ?>
            <a class="text-link" href="<?= esc(site_url('products'), 'attr') ?>">Reset filter</a>
        <?php endif ?>
    </div>
    <?php if ($products === []): ?>
        <div class="empty-state">
            <h3>Produk tidak ditemukan</h3>
            <p>Coba kata kunci lain atau hapus filter untuk melihat seluruh katalog.</p>
            <a class="button button-outline" href="<?= esc(site_url('products'), 'attr') ?>">Lihat Semua Produk</a>
        </div>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <?= view('partials/product_card', ['product' => $product], ['saveData' => false]) ?>
            <?php endforeach ?>
        </div>
        <?= $pager->links('default', 'shopease') ?>
    <?php endif ?>
</div>

<?= $this->endSection() ?>
