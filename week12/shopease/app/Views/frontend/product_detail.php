<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="store-container page-space">
    <a class="text-link back-link" href="<?= esc(site_url('products'), 'attr') ?>"><?= shop_icon('arrow-left') ?> Kembali ke katalog</a>
    <article class="detail-layout">
        <div>
            <img class="detail-photo" id="detail-image" src="<?= esc(product_image_url($product['image']), 'attr') ?>" alt="<?= esc($product['name'], 'attr') ?>" width="720" height="540">
            <?php if (count($images) > 1): ?>
                <div class="button-row mt-3" aria-label="Galeri gambar">
                    <?php foreach ($images as $index => $image): ?>
                        <?php $label = $product['name'] . ', gambar ' . ($index + 1); ?>
                        <a class="gallery-link" href="<?= esc(product_image_url($image['image']), 'attr') ?>"
                           data-gallery-image data-image-alt="<?= esc($label, 'attr') ?>" aria-current="<?= $index === 0 ? 'true' : 'false' ?>">
                            <img class="management-thumb" src="<?= esc(product_image_url($image['image']), 'attr') ?>" alt="<?= esc($label, 'attr') ?>" width="56" height="48">
                        </a>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
        </div>
        <div class="detail-copy">
            <a class="text-link product-category" href="<?= esc(site_url('categories/' . $product['category']), 'attr') ?>"><?= esc($product['categoryName']) ?></a>
            <h1><?= esc($product['name']) ?></h1>
            <p class="price"><?= esc(rupiah($product['price'])) ?></p>
            <p class="stock<?= (int) $product['stock'] === 0 ? ' stock-empty' : '' ?>">
                <?= $product['stock'] > 0 ? 'Stok tersedia: ' . esc($product['stock']) : 'Stok habis' ?>
            </p>
            <div class="product-description">
                <h2>Deskripsi produk</h2>
                <p><?= nl2br(esc($product['description'] ?? 'Belum ada deskripsi.')) ?></p>
            </div>
            <p class="notice">Pembelian belum tersedia.</p>
        </div>
    </article>
</div>

<?= $this->endSection() ?>
