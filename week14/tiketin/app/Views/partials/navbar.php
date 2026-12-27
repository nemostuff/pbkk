<header class="site-header navbar navbar-expand-lg">
    <div class="frame nav-frame">
        <a class="brand" href="<?= site_url('/') ?>"><i class="bi bi-ticket-perforated-fill" aria-hidden="true"></i> TIKETIN</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-nav" aria-controls="main-nav" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>
        <nav class="collapse navbar-collapse" id="main-nav" aria-label="Navigasi utama">
            <div class="navbar-nav public-links">
                <a class="nav-link" href="<?= site_url('/') ?>">Beranda</a>
                <a class="nav-link" href="<?= site_url('events') ?>">Jelajahi event</a>
                <a class="nav-link" href="<?= site_url('/') ?>#kategori">Kategori</a>
                <?php if (session('role') === 'customer'): ?>
                    <a class="nav-link" href="<?= site_url('customer/tickets') ?>">Tiket Saya</a>
                <?php endif ?>
            </div>
            <div class="nav-account">
                <?php if (session('role')): ?>
                    <div class="dropdown">
                        <button class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><?= esc(session('display_name')) ?></button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="<?= site_url(session('role') . '/dashboard') ?>">Dashboard</a>
                            <form method="post" action="<?= site_url('logout') ?>">
                                <?= csrf_field() ?><button class="dropdown-item">Keluar</button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <a class="btn btn-outline-primary" href="<?= site_url('login') ?>">Masuk</a>
                    <a class="btn btn-primary" href="<?= site_url('register') ?>">Daftar</a>
                <?php endif ?>
            </div>
        </nav>
    </div>
</header>
