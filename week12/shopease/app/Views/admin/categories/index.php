<?= $this->extend('layouts/catalog_admin') ?>
<?= $this->section('management') ?>
<header class="section-head mb-3">
    <h1>Kategori</h1>
    <a class="button button-primary" href="<?= esc(site_url('admin/categories/create'), 'attr') ?>">Tambah Kategori</a>
</header>
<?php if ($categories === []): ?>
    <div class="empty-state"><h2>Belum ada kategori</h2><p>Tambah kategori sebelum memasukkan produk.</p></div>
<?php else: ?>
    <p id="category-table-hint" class="management-table-hint muted mb-2">Geser tabel ke samping untuk melihat kolom lainnya.</p>
    <div class="table-responsive management-table" tabindex="0" role="region" aria-label="Daftar kategori" aria-describedby="category-table-hint">
        <table class="table align-middle mb-0">
            <thead><tr><th scope="col">No.</th><th scope="col">Kategori</th><th scope="col">Slug</th><th scope="col">Deskripsi</th><th scope="col">Jumlah Produk</th><th scope="col">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($categories as $index => $category): ?>
                <tr>
                    <td><?= esc($index + 1) ?></td>
                    <th scope="row"><?= esc($category['name']) ?></th>
                    <td><?= esc($category['slug']) ?></td>
                    <td><?= esc($category['description'] ?: 'Tanpa deskripsi') ?></td>
                    <td><?= esc($category['product_count']) ?></td>
                    <td>
                        <div class="button-row">
                            <a class="button button-outline" href="<?= esc(site_url('admin/categories/edit/' . $category['id_category']), 'attr') ?>" aria-label="Ubah <?= esc($category['name'], 'attr') ?>">Ubah</a>
                            <?= view('partials/delete_form', [
                                'action' => 'admin/categories/delete/' . $category['id_category'],
                                'confirmation' => 'Hapus kategori ini?',
                                'label' => 'Hapus ' . $category['name'],
                            ], ['saveData' => false]) ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
