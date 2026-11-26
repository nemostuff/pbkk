<footer class="site-footer">
    <div class="store-container">
        <div class="footer-grid">
            <div>
                <a class="brand" href="<?= esc(site_url('/'), 'attr') ?>">
                    <span class="brand-mark"><?= shop_icon('bag-heart') ?></span>Shop<span class="brand-accent">Ease</span>
                </a>
                <p class="footer-description">Etalase demo untuk menemukan perlengkapan kerja, rumah, dan aktivitas harian.</p>
            </div>
            <nav aria-label="Navigasi footer">
                <h2>Jelajahi</h2>
                <a href="<?= esc(site_url('/'), 'attr') ?>">Beranda</a>
                <a href="<?= esc(site_url('products'), 'attr') ?>">Katalog</a>
                <a href="<?= esc(site_url('about'), 'attr') ?>">Tentang Kami</a>
            </nav>
            <nav aria-label="Kategori produk">
                <h2>Kategori produk</h2>
                <?php foreach (($categories ?? []) as $slug => $category): ?>
                    <a href="<?= esc(site_url('categories/' . ($category['slug'] ?? $slug)), 'attr') ?>"><?= esc($category['name']) ?></a>
                <?php endforeach ?>
                <?php if (empty($categories)): ?><a href="<?= esc(site_url('/') . '#kategori', 'attr') ?>">Semua kategori</a><?php endif ?>
            </nav>
            <div>
                <h2>Bantuan pelanggan</h2>
                <a href="<?= esc(site_url('contact'), 'attr') ?>">Halaman Kontak</a>
                <p class="footer-description">Email demo:<br>halo@shopease.example</p>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?= esc(date('Y')) ?> ShopEase</span>
            <span>Proyek praktikum Web Framework</span>
        </div>
    </div>
</footer>
