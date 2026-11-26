<?php $action = isset($category['id_category']) ? 'update/' . $category['id_category'] : 'store'; ?>
<div class="contact-form account-panel management-form">
    <h1><?= esc($title) ?></h1>
    <form method="post" action="<?= esc(site_url('admin/categories/' . $action), 'attr') ?>">
        <?= csrf_field() ?>
        <?php foreach ([
            ['name' => 'name', 'label' => 'Nama Kategori', 'attributes' => ['required' => 'required', 'minlength' => 3, 'maxlength' => 100]],
            ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'attributes' => ['maxlength' => 10000]],
        ] as $field): ?>
            <?= view('partials/management_field', ['field' => $field + ['value' => $category[$field['name']] ?? '']], ['saveData' => false]) ?>
        <?php endforeach ?>
        <div class="button-row">
            <button type="submit" class="button button-primary">Simpan Kategori</button>
            <a class="button button-outline" href="<?= esc(site_url('admin/categories'), 'attr') ?>">Kembali</a>
        </div>
    </form>
</div>
