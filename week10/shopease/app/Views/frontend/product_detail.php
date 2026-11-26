<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="store-container page-space">
    <a class="text-link back-link" href="<?= esc(site_url('products'), 'attr') ?>"><?= shop_icon('arrow-left') ?> Kembali ke katalog</a>
    <article class="detail-layout">
        <img class="detail-photo" src="<?= esc(base_url('assets/images/products/' . $product['image']), 'attr') ?>" alt="<?= esc($product['name'], 'attr') ?>" width="720" height="540">
        <div class="detail-copy">
            <a class="text-link product-category" href="<?= esc(site_url('categories/' . $product['category']), 'attr') ?>"><?= esc($product['categoryName']) ?></a>
            <h1><?= esc($product['name']) ?></h1>
            <p class="price"><?= esc(rupiah($product['price'])) ?></p>
            <p class="stock<?= $product['stock'] === 0 ? ' stock-empty' : '' ?>">
                <?= $product['stock'] > 0 ? 'Stok tersedia: ' . esc($product['stock']) : 'Stok habis' ?>
            </p>
            <div class="product-description">
                <h2>Deskripsi produk</h2>
                <p><?= esc($product['description']) ?></p>
            </div>
            <p class="notice">Harga dan stok merupakan data demonstrasi. Pembelian belum tersedia.</p>
        </div>
    </article>
</div>

<?= $this->endSection() ?>
