<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($judul) ?> | TokoKu</title>
    <link rel="stylesheet" href="<?= base_url('assets/sb-admin-2.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/tokoku.css') ?>">
</head>
<body>
<a class="sr-only sr-only-focusable" href="#utama">Lewati navigasi</a>
<div class="app-frame">
    <aside class="side">
        <a class="brand" href="<?= site_url() ?>">TokoKu</a>
        <nav aria-label="Katalog">
            <a href="<?= site_url('toko') ?>">Semua Produk</a>
            <p>Kategori produk</p>
            <?php foreach ($kategori as $item): ?>
                <a href="<?= site_url('toko/kategori/'.$item['id']) ?>"><?= html_escape($item['nama']) ?></a>
            <?php endforeach ?>
        </nav>
        <?php if (($akun['role'] ?? '') === 'admin'): ?>
            <nav aria-label="Administrator">
                <p>Administrator</p>
                <a href="<?= site_url('admin') ?>">Dashboard</a>
                <a href="<?= site_url('admin/barang') ?>">Data Produk</a>
                <a href="<?= site_url('admin/invoice') ?>">Invoice Penjualan</a>
            </nav>
        <?php endif ?>
    </aside>
    <div class="workspace">
        <header class="topbar">
            <span>Toko online praktikum</span>
            <nav aria-label="Akun dan keranjang">
                <a href="<?= site_url('toko/keranjang') ?>">Keranjang (<?= (int) $jumlah_cart ?>)</a>
                <?php if ($akun): ?>
                    <span><?= html_escape($akun['nama']) ?></span>
                    <?= form_open('akun/keluar') ?>
                    <button class="btn btn-outline-primary">Keluar</button>
                    <?= form_close() ?>
                <?php else: ?>
                    <a href="<?= site_url('akun/login') ?>">Masuk</a>
                    <a href="<?= site_url('akun/daftar') ?>">Daftar Akun</a>
                <?php endif ?>
            </nav>
        </header>
        <main id="utama" class="workspace-page">
            <h1><?= html_escape($judul) ?></h1>
            <?php foreach (['berhasil' => 'success', 'gagal' => 'danger'] as $key => $style): ?>
                <?php if ($notice = $this->session->flashdata($key)): ?>
                    <p class="alert alert-<?= $style ?>" role="status"><?= html_escape($notice) ?></p>
                <?php endif ?>
            <?php endforeach ?>
            <?= validation_errors('<p class="alert alert-danger" role="alert">', '</p>') ?>
            <?php if (!empty($error)): ?><p class="alert alert-danger" role="alert"><?= html_escape($error) ?></p><?php endif ?>
            <?php $this->load->view($view) ?>
        </main>
    </div>
</div>
</body>
</html>
