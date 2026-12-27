<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> | TIKETIN</title>
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/dataTables.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/tiketin.css') ?>">
</head>
<body>
<a class="skip-link" href="#main">Ke konten utama</a>
<?= $this->include('partials/navbar') ?>
<main id="main" tabindex="-1">
    <?= $this->include('partials/flash') ?>
    <?= $this->renderSection('main') ?>
</main>
<footer class="site-footer">
    <div class="frame footer-content">
        <div><strong>TIKETIN</strong><p>Temukan event, pesan tiket, dan simpan e-tiket di akunmu.</p></div>
        <a href="<?= site_url('events') ?>">Lihat katalog event</a>
    </div>
</footer>
<script src="<?= base_url('assets/vendor/bootstrap.bundle.min.js') ?>" defer></script>
<script src="<?= base_url('assets/vendor/jquery.min.js') ?>" defer></script>
<script src="<?= base_url('assets/vendor/dataTables.min.js') ?>" defer></script>
<script src="<?= base_url('assets/js/tiketin.js') ?>" defer></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
