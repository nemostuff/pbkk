<?php
$role = session()->get('role');
$path = trim(uri_string(), '/');
$nav = [
    [$role === 'operator' ? 'operator' : 'admin', 'Dashboard', 'house-door'],
    ['admin/products', 'Produk', 'bag'],
    ['admin/categories', 'Kategori', 'tag'],
    ['admin/inventory', 'Inventaris', 'list'],
    ['', 'Lihat Toko', 'bag-heart'],
];
?>
<nav class="nav-links management-nav" aria-label="Menu pengelolaan">
    <?php foreach ($nav as [$url, $label, $icon]): ?>
        <?php $active = $path === $url || ($url !== '' && $url !== 'admin' && str_starts_with($path, $url . '/')); ?>
        <a href="<?= esc(site_url($url), 'attr') ?>"<?= $active ? ' class="current" aria-current="page"' : '' ?>>
            <?= shop_icon($icon) ?> <?= esc($label) ?>
        </a>
    <?php endforeach ?>
    <?= $this->include('partials/logout_form') ?>
</nav>
