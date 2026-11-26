<?php
$navigation = [
    'home' => ['Beranda', site_url('/')],
    'products' => ['Katalog', site_url('products')],
    'categories' => ['Kategori', site_url('/') . '#kategori'],
    'about' => ['Tentang Kami', site_url('about')],
    'contact' => ['Kontak', site_url('contact')],
];
?>
<header class="site-header">
    <div class="top-strip">
        <div class="store-container strip-inner">
            <span>Etalase demo ShopEase</span>
            <a href="<?= esc(site_url('/'), 'attr') ?>#promo">Lihat promo pilihan <?= shop_icon('arrow-right') ?></a>
        </div>
    </div>
    <div class="store-container navbar-main">
        <a class="brand" href="<?= esc(site_url('/'), 'attr') ?>">
            <span class="brand-mark"><?= shop_icon('bag-heart') ?></span>Shop<span class="brand-accent">Ease</span>
        </a>
        <button type="button" class="icon-button menu-toggle" aria-controls="store-menu" aria-expanded="false" hidden>
            <?= shop_icon('list') ?> Menu
        </button>
        <form class="nav-search" role="search" aria-label="Pencarian toko" action="<?= esc(site_url('products'), 'attr') ?>" method="get">
            <label for="nav-q" class="visually-hidden">Cari produk</label>
            <input type="search" name="q" id="nav-q" placeholder="Cari produk favoritmu…" maxlength="100" required>
            <button type="submit" class="icon-button" aria-label="Cari produk"><?= shop_icon('search') ?></button>
        </form>
        <div id="store-menu" class="store-menu">
            <nav aria-label="Navigasi utama" class="nav-links">
                <?php foreach ($navigation as $key => [$label, $url]): ?>
                    <a href="<?= esc($url, 'attr') ?>"<?= ($activePage ?? '') === $key ? ' class="current" aria-current="' . ($key === 'categories' ? 'true' : 'page') . '"' : '' ?>><?= esc($label) ?></a>
                <?php endforeach ?>
            </nav>
            <div class="account-actions">
                <button type="button" class="icon-button" aria-label="Keranjang (belum tersedia)" data-unavailable="Keranjang belum tersedia" hidden><?= shop_icon('cart3') ?></button>
                <button type="button" class="button button-outline" data-unavailable="Masuk belum tersedia" hidden>Masuk</button>
                <button type="button" class="button button-primary" data-unavailable="Daftar belum tersedia" hidden>Daftar</button>
                <noscript><small>Akun dan keranjang belum tersedia.</small></noscript>
            </div>
        </div>
    </div>
</header>
