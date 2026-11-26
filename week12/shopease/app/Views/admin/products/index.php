<?= $this->extend('layouts/catalog_admin') ?>
<?= $this->section('management') ?>
<header class="section-head mb-3">
    <h1><?= esc($title) ?></h1>
    <a class="button button-primary" href="<?= esc(site_url('admin/products/create'), 'attr') ?>">Tambah Produk</a>
</header>
<?php $path = $inventory ? 'admin/inventory' : 'admin/products'; ?>
<form class="catalog-filters management-filters" method="get" action="<?= esc(site_url($path), 'attr') ?>" aria-label="Filter produk">
    <div>
        <label for="filter-q">Nama Produk</label>
        <input id="filter-q" type="search" name="q" maxlength="150" value="<?= esc($filters['q'], 'attr') ?>" placeholder="Contoh: headphone">
    </div>
    <?php
    $categoryOptions = array_column($categories, 'name', 'id_category');
    $selects = [
        'category' => ['Kategori', ['' => 'Semua kategori'] + $categoryOptions],
        'stock' => ['Stok', ['' => 'Semua stok'] + $stockOptions],
        'status' => ['Status', ['' => 'Semua status'] + $statuses],
    ];
    ?>
    <?php foreach ($selects as $key => [$label, $options]): ?>
        <div>
            <label for="filter-<?= esc($key, 'attr') ?>"><?= esc($label) ?></label>
            <select name="<?= esc($key, 'attr') ?>" id="filter-<?= esc($key, 'attr') ?>">
                <?php foreach ($options as $value => $option): ?>
                    <option value="<?= esc($value, 'attr') ?>"<?= (string) $value === $filters[$key] ? ' selected' : '' ?>><?= esc($option) ?></option>
                <?php endforeach ?>
            </select>
        </div>
    <?php endforeach ?>
    <button type="submit" class="button button-primary">Terapkan</button>
</form>
<div class="section-head catalog-results">
    <h2><?= esc($pager->getTotal()) ?> produk</h2>
    <a class="text-link" href="<?= esc(site_url($path), 'attr') ?>">Reset filter</a>
</div>
<?php if ($products === []): ?>
    <div class="empty-state"><h2>Produk tidak ditemukan</h2><p>Ubah kata kunci atau reset filter untuk melihat produk lain.</p></div>
<?php else: ?>
    <p id="product-table-hint" class="management-table-hint muted mb-2">Geser tabel ke samping untuk melihat kolom lainnya.</p>
    <div class="table-responsive management-table product-management-table" tabindex="0" role="region" aria-label="Daftar produk" aria-describedby="product-table-hint">
        <table class="table align-middle mb-0">
            <thead><tr><th scope="col">No.</th><th scope="col">Gambar</th><th scope="col">Produk</th><th scope="col">Kategori</th><th scope="col">Harga</th><th scope="col">Stok</th><th scope="col">Status</th><th scope="col">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($products as $index => $product): ?>
                <?php $id = $product['id_product']; ?>
                <tr>
                    <td><?= esc(($pager->getCurrentPage() - 1) * $perPage + $index + 1) ?></td>
                    <td><img class="management-thumb" src="<?= esc(product_image_url($product['image']), 'attr') ?>" alt="" width="56" height="48"></td>
                    <th scope="row"><?= esc($product['name']) ?></th>
                    <td><?= esc($product['categoryName']) ?></td>
                    <td><?= esc(rupiah($product['price'])) ?></td>
                    <td class="text-nowrap">
                        <span class="stock<?= (int) $product['stock'] === 0 ? ' stock-empty' : '' ?>"><?= esc(stock_label((int) $product['stock'])) ?>: <?= esc($product['stock']) ?></span>
                        <?php if ($inventory): ?>
                            <form class="management-stock mt-2" method="post" action="<?= esc(site_url('admin/products/stock/' . $id), 'attr') ?>">
                                <?= csrf_field() ?>
                                <input name="from" type="hidden" value="inventory">
                                <label class="visually-hidden" for="stock-<?= esc($id, 'attr') ?>">Stok baru untuk <?= esc($product['name']) ?></label>
                                <input class="form-control" id="stock-<?= esc($id, 'attr') ?>" type="number" name="stock" min="0" max="2147483647" step="1" value="<?= esc($product['stock'], 'attr') ?>" required>
                                <button class="button button-outline" type="submit">Simpan</button>
                            </form>
                        <?php endif ?>
                    </td>
                    <td><span class="badge <?= $product['status'] === 'tersedia' ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= esc($statuses[$product['status']]) ?></span></td>
                    <td>
                        <div class="button-row">
                            <a class="button button-outline" href="<?= esc(site_url('admin/products/edit/' . $id), 'attr') ?>" aria-label="Ubah <?= esc($product['name'], 'attr') ?>">Ubah</a>
                            <?= view('partials/delete_form', [
                                'action' => 'admin/products/delete/' . $id,
                                'confirmation' => 'Hapus produk dan seluruh gambarnya?',
                                'label' => 'Hapus ' . $product['name'],
                            ], ['saveData' => false]) ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <?= $pager->links('default', 'shopease') ?>
<?php endif ?>
<?= $this->endSection() ?>
