<article class="product-card">
    <a class="product-picture" href="<?= esc(site_url('products/' . $product['id']), 'attr') ?>" aria-label="Lihat <?= esc($product['name'], 'attr') ?>">
        <img src="<?= esc(base_url('assets/images/products/' . $product['image']), 'attr') ?>" alt="<?= esc($product['name'], 'attr') ?>" loading="lazy" width="720" height="540">
    </a>
    <div class="product-info">
        <p class="product-category"><?= esc($product['categoryName']) ?></p>
        <h3><?= esc($product['name']) ?></h3>
        <p class="price"><?= esc(rupiah($product['price'])) ?></p>
        <div class="product-actions">
            <span class="stock<?= $product['stock'] === 0 ? ' stock-empty' : '' ?>">
                <?= $product['stock'] > 0 ? 'Stok: ' . esc($product['stock']) : 'Stok habis' ?>
            </span>
            <a class="button button-outline detail-button" href="<?= esc(site_url('products/' . $product['id']), 'attr') ?>" aria-label="Detail <?= esc($product['name'], 'attr') ?>">Detail</a>
        </div>
    </div>
</article>
