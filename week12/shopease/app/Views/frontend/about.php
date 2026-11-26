<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="store-container page-space">
    <section class="about-panel">
        <div class="page-intro">
            <p class="eyebrow">Tentang Kami</p>
            <h1>Kenalan dengan ShopEase.</h1>
            <p>ShopEase adalah etalase demo untuk mencari dan membandingkan perlengkapan sehari-hari, mulai dari elektronik hingga kebutuhan rumah.</p>
            <a class="button button-primary" href="<?= esc(site_url('products'), 'attr') ?>">Jelajahi Katalog <?= shop_icon('arrow-right') ?></a>
        </div>
        <aside class="about-note" aria-labelledby="objective-title">
            <span class="tile-icon"><?= shop_icon('bag-heart') ?></span>
            <h2 id="objective-title">Tujuan aplikasi</h2>
            <p>ShopEase dibuat untuk Praktikum 3 mata kuliah Web Framework. Proyek ini mendemonstrasikan cara route menerima permintaan, controller menyiapkan data, dan view menampilkan katalog dengan CodeIgniter 4.</p>
        </aside>
    </section>
</div>
<?= $this->include('partials/benefits') ?>

<?= $this->endSection() ?>
