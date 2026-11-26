<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Katalog ShopEase: temukan elektronik, fashion, dan perlengkapan sehari-hari.">
    <title><?= esc($title) ?> | ShopEase</title>
    <link rel="icon" href="<?= esc(base_url('assets/vendor/bag-heart.svg'), 'attr') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= esc(base_url('assets/vendor/bootstrap.min.css'), 'attr') ?>">
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/style.css'), 'attr') ?>">
    <script src="<?= esc(base_url('assets/js/main.js'), 'attr') ?>" defer></script>
</head>
<body>
    <a class="skip-link" href="#main">Lewati ke konten</a>
    <?= $this->include('partials/navbar') ?>
    <main id="main" tabindex="-1">
        <?= $this->renderSection('content') ?>
    </main>
    <?= $this->include('partials/footer') ?>
    <dialog id="availability" aria-labelledby="availability-title">
        <form method="dialog">
            <button type="submit" class="icon-button dialog-close" aria-label="Tutup"><?= shop_icon('x') ?></button>
            <h2 id="availability-title">Fitur belum tersedia</h2>
            <p class="muted">ShopEase saat ini adalah etalase demo. Akun dan keranjang belum tersedia. Kamu tetap bisa melihat katalog dan detail produk.</p>
            <a class="button button-primary" href="<?= esc(site_url('products'), 'attr') ?>">Lihat Katalog</a>
        </form>
    </dialog>
</body>
</html>
