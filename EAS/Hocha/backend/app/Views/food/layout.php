<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#351814">
  <meta name="description" content="Pesan teh seduh, matcha, tea fizz, dan dessert berbahan teh Hōcha.">
  <title><?= esc($title) ?> · Hōcha</title>
  <link rel="icon" href="<?= base_url('assets/mark.svg') ?>" type="image/svg+xml">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/dinepro/style.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/hocha.css') ?>?v=<?= filemtime(FCPATH . 'assets/hocha.css') ?>">
  <script defer src="<?= base_url('assets/vendor/bootstrap.bundle.min.js') ?>"></script>
  <script defer src="<?= base_url('assets/hocha.js') ?>?v=<?= filemtime(FCPATH . 'assets/hocha.js') ?>"></script>
  <?php if ($body === 'payment'): ?><script defer src="<?= base_url('assets/vendor/qrcode.js') ?>"></script><?php endif ?>
</head>
<?php
$admin = ($account['role'] ?? '') === 'admin';
$route = uri_string();
$adminArea = $admin && ($route === 'admin' || str_starts_with($route, 'admin/') || $body === 'detail');
$adminRoute = $body === 'detail' ? 'admin/pesanan' : $route;
?>
<body<?= $adminArea ? ' class="admin-area"' : '' ?>>
<a href="#konten" class="visually-hidden-focusable skip">Ke konten utama</a>
<header class="site-header" id="atas" tabindex="-1">
  <nav class="navbar navbar-expand-lg custom-navbar" aria-label="Navigasi utama">
    <div class="container">
      <a class="brand" href="<?= site_url() ?>" aria-label="Hōcha — beranda">
        <img src="<?= base_url('assets/mark.svg') ?>" alt="" width="39" height="39"><span>hōcha<span class="brand-period">.</span></span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
      <div id="navigation" class="collapse navbar-collapse">
        <div class="navbar-nav mx-auto">
          <a class="nav-link" href="<?= site_url('menu') ?>" <?= str_starts_with(uri_string(), 'menu') ? 'aria-current="page"' : '' ?>>Menu</a>
          <a class="nav-link" href="<?= site_url('bantuan') ?>" <?= uri_string() === 'bantuan' ? 'aria-current="page"' : '' ?>>Bantuan</a>
          <?php if ($admin): ?>
            <a class="nav-link" href="<?= site_url('admin') ?>">Panel Admin</a>
          <?php elseif ($account): ?>
            <a class="nav-link" href="<?= site_url('pesanan') ?>">Pesanan Saya</a>
            <a class="nav-link" href="<?= site_url('profil') ?>">Profil</a>
          <?php endif ?>
        </div>
        <div class="nav-actions">
          <?php if ($account): ?>
            <form method="post" action="<?= site_url('keluar') ?>"><?= csrf_field() ?><button class="btn btn-text" type="submit">Keluar</button></form>
          <?php else: ?>
            <a class="btn btn-text" href="<?= site_url('masuk') ?>">Masuk</a>
          <?php endif ?>
          <?php if (!$admin): ?>
            <a class="btn btn-bag" href="<?= site_url('keranjang') ?>"><img src="<?= base_url('assets/bag.svg') ?>" alt="" width="19" height="19"> Keranjang <span class="bag-count"><?= $cartCount ?></span></a>
          <?php endif ?>
        </div>
      </div>
    </div>
  </nav>
</header>
<?php if ($adminArea): ?>
  <nav class="admin-nav" aria-label="Navigasi admin"><div class="container">
    <?php foreach (['admin'=>'Dashboard','admin/menu'=>'Menu','admin/kategori'=>'Kategori','admin/pesanan'=>'Pesanan','admin/laporan'=>'Laporan','admin/pengguna'=>'Pengguna'] as $link => $label): ?>
      <?php $active = $adminRoute === $link || ($link !== 'admin' && str_starts_with($adminRoute, $link . '/')); ?>
      <a href="<?= site_url($link) ?>" <?= $active ? 'class="current" aria-current="page"' : '' ?>><?= $label ?></a>
    <?php endforeach ?>
  </div></nav>
<?php endif ?>
<main id="konten">
  <?php if ($body !== 'catalog'): ?><?= view('food/flash') ?><?php endif ?>
  <?= view('food/' . $body, get_defined_vars()) ?>
</main>
<a class="scroll-top" href="#atas" data-scroll-top hidden aria-label="Kembali ke atas" title="Kembali ke atas"><span aria-hidden="true">↑</span></a>
<?= view('food/footer') ?>
</body>
</html>
