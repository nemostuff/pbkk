<?php $admin = (bool) $this->session->userdata('admin_id') && !in_array($halaman, ['kampus','kontak','login'], true); ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= html_escape($judul) ?> | SIAKAD</title>
    <link rel="stylesheet" href="<?= base_url('assets/sb-admin-2.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/siakad.css') ?>">
</head>
<body>
<a class="sr-only sr-only-focusable" href="#utama">Lewati navigasi</a>
<div class="<?= $admin ? 'admin-frame' : 'public-frame' ?>">
<?php if ($admin): ?>
    <aside class="side">
        <a class="brand" href="<?= site_url('admin') ?>">SIAKAD <span>Administrator</span></a>
        <nav aria-label="Administrator">
            <p>Akademik</p>
            <?php foreach (['jurusan','prodi','mata_kuliah','mahasiswa','tahun_akademik','dosen'] as $key): ?>
                <a href="<?= site_url('admin/data/'.$key) ?>"><?= html_escape($modul[$key][0]) ?></a>
            <?php endforeach ?>
            <p>Studi</p>
            <?php foreach (['krs'=>'KRS','khs'=>'KHS','nilai'=>'Input Nilai','transkrip'=>'Transkrip Nilai'] as $key => $name): ?>
                <a href="<?= site_url('admin/studi/'.$key) ?>"><?= $name ?></a>
            <?php endforeach ?>
            <p>Website dan akses</p>
            <?php foreach (['users','identitas','tentang','informasi'] as $key): ?>
                <a href="<?= site_url('admin/data/'.$key) ?>"><?= html_escape($modul[$key][0]) ?></a>
            <?php endforeach ?>
            <a href="<?= site_url('admin/pesan') ?>">Pesan Masuk</a>
        </nav>
    </aside>
<?php endif ?>
<div class="main-frame">
    <header class="topbar">
        <a href="<?= site_url() ?>" class="top-brand"><?= html_escape($kampus['nama'] ?? 'SIAKAD') ?></a>
        <nav aria-label="Portal">
            <a href="<?= site_url('kampus/kontak') ?>">Hubungi Kami</a>
            <?php if ($admin): ?>
                <?= form_open('kampus/logout', ['class' => 'd-inline']) ?>
                    <button class="btn btn-outline-primary" type="submit">Keluar</button>
                <?= form_close() ?>
            <?php else: ?>
                <a href="<?= site_url('kampus/login') ?>"><?= $this->session->userdata('admin_id') ? 'Dashboard' : 'Masuk' ?></a>
            <?php endif ?>
        </nav>
    </header>
    <main id="utama" class="page">
        <h1><?= html_escape($judul) ?></h1>
        <?php foreach (['berhasil' => 'success', 'gagal' => 'danger'] as $key => $style): ?>
            <?php if ($notice = $this->session->flashdata($key)): ?>
                <div class="alert alert-<?= $style ?>" role="status"><?= html_escape($notice) ?></div>
            <?php endif ?>
        <?php endforeach ?>
        <?= validation_errors('<div class="alert alert-danger" role="alert">', '</div>') ?>
        <?php if (!empty($error)): ?><div class="alert alert-danger" role="alert"><?= html_escape($error) ?></div><?php endif ?>
        <?php $this->load->view($halaman) ?>
    </main>
</div>
</div>
</body>
</html>
