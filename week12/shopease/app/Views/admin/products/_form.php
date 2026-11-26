<?php
$action = isset($product['id_product']) ? 'update/' . $product['id_product'] : 'store';
$fields = [
    ['name' => 'name', 'label' => 'Nama Produk', 'attributes' => ['required' => 'required', 'minlength' => 3, 'maxlength' => 150]],
    ['name' => 'id_category', 'label' => 'Kategori', 'type' => 'select',
        'options' => ['' => 'Pilih kategori'] + array_column($categories, 'name', 'id_category'), 'attributes' => ['required' => 'required']],
    ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'attributes' => ['maxlength' => 10000]],
    ['name' => 'price', 'label' => 'Harga (Rp)', 'type' => 'number',
        'attributes' => ['required' => 'required', 'min' => 0, 'max' => '9999999999.99', 'step' => '0.01']],
    ['name' => 'stock', 'label' => 'Stok', 'type' => 'number',
        'attributes' => ['required' => 'required', 'min' => 0, 'max' => 2147483647, 'step' => 1], 'value' => 0],
    ['name' => 'status', 'label' => 'Status Produk', 'type' => 'select', 'options' => $statuses, 'value' => 'tersedia'],
    ['name' => 'images', 'label' => 'Gambar Produk', 'type' => 'file',
        'attributes' => ['accept' => 'image/jpeg,image/png,image/webp', 'multiple' => 'multiple',
            'data-image-preview' => $imageLimit, 'aria-describedby' => 'upload-hint']],
];
?>
<div class="contact-form account-panel management-form">
    <h1><?= esc($title) ?></h1>
    <?php if ($categories === []): ?>
        <p class="notice">Belum ada kategori. <a class="text-link" href="<?= esc(site_url('admin/categories/create'), 'attr') ?>">Tambah Kategori</a></p>
    <?php endif ?>
    <form method="post" enctype="multipart/form-data" action="<?= esc(site_url('admin/products/' . $action), 'attr') ?>">
        <?= csrf_field() ?>
        <?php foreach ($fields as $field): ?>
            <?php $field['value'] = $product[$field['name']] ?? $field['value'] ?? ''; ?>
            <?= view('partials/management_field', ['field' => $field], ['saveData' => false]) ?>
        <?php endforeach ?>
        <p id="upload-hint" class="muted">JPG, PNG, atau WebP. Maksimal <?= esc($imageLimit) ?> gambar per unggahan, 2 MB per gambar. Jika penyimpanan gagal, pilih ulang file.</p>
        <div id="image-preview" class="management-gallery mb-3" aria-label="Pratinjau gambar" aria-live="polite"></div>
        <div class="button-row">
            <button type="submit" class="button button-primary"<?= $categories === [] ? ' disabled' : '' ?>>Simpan Produk</button>
            <a class="button button-outline" href="<?= esc(site_url('admin/products'), 'attr') ?>">Kembali</a>
        </div>
    </form>
</div>
