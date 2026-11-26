<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="store-container page-space">
    <div class="empty-state">
        <p class="eyebrow">404</p>
        <h1><?= esc($title) ?></h1>
        <p>Alamat ini tidak tersedia. Kamu bisa kembali mencari produk melalui katalog.</p>
        <a class="button button-primary" href="<?= esc(site_url('products'), 'attr') ?>">Kembali ke Katalog</a>
    </div>
</div>

<?= $this->endSection() ?>
