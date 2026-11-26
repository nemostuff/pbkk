<?php
$navigation = [
    'home' => ['Beranda', site_url('/')],
    'products' => ['Katalog', site_url('products')],
    'categories' => ['Kategori', site_url('/') . '#kategori'],
    'about' => ['Tentang Kami', site_url('about')],
    'contact' => ['Kontak', site_url('contact')],
];
$account = session();
$dashboard = match ($account->get('role')) {
    'admin' => ['admin', 'Dashboard Admin'],
    'operator' => ['operator', 'Dashboard Operator'],
    default => null,
};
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
                <?php if ($account->get('isLoggedIn') === true): ?>
                    <details class="account-menu">
                        <summary class="button button-outline">
                            <span class="account-avatar" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($account->get('name'), 0, 1))) ?></span>
                            <span class="account-name"><?= esc($account->get('name')) ?></span>
                            <span class="account-chevron" aria-hidden="true"></span>
                        </summary>
                        <div class="account-menu-panel">
                            <p class="muted mb-2">Akun ShopEase</p>
                            <?php if ($dashboard !== null): ?>
                                <a class="button button-primary w-100 mb-2" href="<?= esc(site_url($dashboard[0]), 'attr') ?>"><?= esc($dashboard[1]) ?></a>
                            <?php endif ?>
                            <?= $this->include('partials/logout_form') ?>
                        </div>
                    </details>
                <?php else: ?>
                    <a class="button button-outline" href="<?= esc(site_url('login'), 'attr') ?>">Masuk</a>
                    <a class="button button-primary" href="<?= esc(site_url('register'), 'attr') ?>">Daftar</a>
                <?php endif ?>
                <noscript><small>Keranjang belum tersedia.</small></noscript>
            </div>
        </div>
    </div>
</header>
