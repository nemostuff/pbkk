<header class="contact-form account-panel mb-4">
    <h1><?= esc($title) ?></h1>
    <?= $this->include('partials/dashboard_account') ?>
    <div class="button-row">
        <a class="button button-primary" href="<?= esc(site_url('admin/products/create'), 'attr') ?>">Tambah Produk</a>
        <a class="button button-outline" href="<?= esc(site_url('admin/categories'), 'attr') ?>">Kelola Kategori</a>
    </div>
</header>
<section aria-labelledby="summary-title">
    <h2 id="summary-title" class="mb-3">Ringkasan Katalog</h2>
    <dl class="row g-3">
        <?php foreach ($stats as $label => $total): ?>
            <div class="col-6 col-md-4">
                <div class="management-stat">
                    <dt><?= esc($label) ?></dt>
                    <dd class="price mb-0"><?= esc($total) ?></dd>
                </div>
            </div>
        <?php endforeach ?>
    </dl>
</section>
<div class="row g-4 mt-1">
    <?php foreach ([
        ['Produk Terbaru', $recent, 'admin/products', 'Lihat Semua Produk', 'Belum ada produk.'],
        ['Produk Stok Rendah', $lowStock, 'admin/inventory?stock=low', 'Lihat Stok Rendah', 'Tidak ada produk dengan stok rendah.'],
    ] as [$heading, $items, $path, $link, $empty]): ?>
        <section class="col-md-6">
            <div class="contact-form">
                <h2><?= esc($heading) ?></h2>
                <?php if ($items === []): ?>
                    <p class="muted"><?= esc($empty) ?></p>
                <?php else: ?>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($items as $item): ?>
                            <li class="d-flex flex-wrap align-items-center justify-content-between column-gap-3 border-bottom">
                                <a class="text-link" href="<?= esc(site_url('admin/products/edit/' . $item['id_product']), 'attr') ?>"><?= esc($item['name']) ?></a>
                                <span class="muted"><?= esc($item['stock']) ?> unit</span>
                            </li>
                        <?php endforeach ?>
                    </ul>
                <?php endif ?>
                <a class="text-link" href="<?= esc(site_url($path), 'attr') ?>"><?= esc($link) ?></a>
            </div>
        </section>
    <?php endforeach ?>
</div>
