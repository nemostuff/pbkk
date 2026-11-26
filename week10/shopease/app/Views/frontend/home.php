<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="store-container">
    <section id="promo" class="hero" aria-labelledby="hero-title">
        <div class="hero-copy">
            <p class="eyebrow feature-label"><?= shop_icon('tag') ?> Promo pilihan · Demo</p>
            <h1 id="hero-title"><?= esc($promotion['headline']) ?></h1>
            <p class="hero-description"><?= esc($promotion['description']) ?></p>
            <div class="button-row">
                <a class="button button-primary" href="#produk-terbaru">Belanja Sekarang <?= shop_icon('arrow-right') ?></a>
                <a class="button button-outline" href="<?= esc(site_url('products'), 'attr') ?>">Lihat Katalog</a>
            </div>
        </div>
        <figure class="hero-visual">
            <img class="hero-photo" src="<?= esc(base_url('assets/images/banners/headphone.jpg'), 'attr') ?>" width="1080" height="850" fetchpriority="high" alt="Headphone nirkabel hitam di atas meja putih">
            <figcaption class="hero-caption">
                <span>Penawaran demo</span>
                <a href="<?= esc(site_url('products/' . $promotion['featured']['id']), 'attr') ?>"><?= esc($promotion['featured']['name']) ?></a>
                <span class="promo-price">
                    <del aria-label="Harga reguler simulasi: <?= esc(rupiah($promotion['demoRegularPrice']), 'attr') ?>"><?= esc(rupiah($promotion['demoRegularPrice'])) ?></del>
                    <strong><?= esc(rupiah($promotion['featured']['price'])) ?></strong>
                </span>
            </figcaption>
        </figure>
    </section>

    <section id="kategori" class="shop-section" aria-labelledby="categories-title" tabindex="-1">
        <div class="section-head">
            <div>
                <p class="eyebrow">Pilih sesuai kebutuhan</p>
                <h2 id="categories-title">Belanja per Kategori</h2>
            </div>
            <a class="text-link" href="<?= esc(site_url('products'), 'attr') ?>">Semua kategori <?= shop_icon('arrow-right') ?></a>
        </div>
        <div class="category-grid">
            <?php foreach ($categories as $slug => $category): ?>
                <a class="category-tile" href="<?= esc(site_url('categories/' . $slug), 'attr') ?>">
                    <span class="tile-icon"><?= shop_icon($category['icon']) ?></span>
                    <span><?= esc($category['name']) ?></span>
                </a>
            <?php endforeach ?>
        </div>
    </section>

    <section id="produk-terbaru" class="shop-section" aria-labelledby="latest-title" tabindex="-1">
        <div class="section-head">
            <div>
                <p class="eyebrow">Baru di etalase</p>
                <h2 id="latest-title">Produk Terbaru</h2>
            </div>
            <a class="text-link" href="<?= esc(site_url('products'), 'attr') ?>">Ke katalog <?= shop_icon('arrow-right') ?></a>
        </div>
        <div class="product-grid">
            <?php foreach ($latestProducts as $product): ?>
                <?= view('partials/product_card', ['product' => $product], ['saveData' => false]) ?>
            <?php endforeach ?>
        </div>
    </section>

    <section class="spotlight" aria-labelledby="spotlight-title">
        <div class="spotlight-copy">
            <p class="eyebrow">Sorotan elektronik · Demo</p>
            <h2 id="spotlight-title">Pantau aktivitas dari pergelangan tangan.</h2>
            <p><?= esc($promotion['secondary']['name']) ?> tersedia di etalase demo dengan harga <?= esc(rupiah($promotion['secondary']['price'])) ?>.</p>
            <a class="button button-light" href="<?= esc(site_url('categories/' . $promotion['secondary']['category']), 'attr') ?>">Lihat Koleksi Elektronik</a>
        </div>
        <img src="<?= esc(base_url('assets/images/banners/smartwatch.jpg'), 'attr') ?>" width="920" height="520" loading="lazy" alt="Jam pintar hitam dengan layar menyala">
    </section>

    <section class="shop-section best-section" aria-labelledby="best-title">
        <div class="section-head">
            <div>
                <p class="eyebrow">Koleksi pilihan</p>
                <h2 id="best-title">Produk Terlaris</h2>
                <p class="muted mb-0 mt-2">Pilihan demonstrasi untuk menampilkan contoh produk terlaris. Belum ada data penjualan.</p>
            </div>
        </div>
        <div class="product-grid">
            <?php foreach ($bestSellers as $product): ?>
                <?= view('partials/product_card', ['product' => $product], ['saveData' => false]) ?>
            <?php endforeach ?>
        </div>
    </section>
</div>
<?= $this->include('partials/benefits') ?>

<?= $this->endSection() ?>
