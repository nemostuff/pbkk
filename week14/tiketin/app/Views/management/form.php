<?= $this->extend('layouts/portal') ?>
<?= $this->section('workspace') ?>
<p><a href="<?= site_url($path) ?>">Kembali ke daftar</a></p>
<form class="surface form-stack" method="post" enctype="multipart/form-data" action="<?= site_url($path . ($id ? "/$id" : '')) ?>">
    <?= csrf_field() ?>
    <?php if ($id): ?><input type="hidden" name="_method" value="PUT"><?php endif ?>
    <?php foreach ($fields as $key => $field): ?>
        <?= view('partials/management-input', ['key' => $key, 'field' => $field, 'row' => $row, 'id' => $id]) ?>
    <?php endforeach ?>
    <button class="btn btn-primary">Simpan</button>
</form>
<?php if ($path === 'admin/events' && $id): ?>
    <section class="surface mt-4">
        <h2>Penugasan petugas</h2>
        <?php if (!$assigned): ?><p>Belum ada petugas untuk event ini.</p><?php endif ?>
        <?php foreach ($assigned as $officer): ?>
            <form method="post" class="actions mb-2" action="<?= site_url($path . '/' . $id . '/officers') ?>">
                <?= csrf_field() ?><input type="hidden" name="officer" value="<?= (int) $officer ?>">
                <span><?= esc($officers[$officer] ?? "Petugas #$officer (nonaktif)") ?></span>
                <button class="btn btn-outline-danger" name="action" value="remove">Lepas penugasan</button>
            </form>
        <?php endforeach ?>
        <?php if ($officers): ?>
            <form method="post" class="form-stack" action="<?= site_url($path . '/' . $id . '/officers') ?>">
                <?= csrf_field() ?>
                <label>Petugas aktif<select class="form-select" name="officer" required>
                    <option value="">Pilih petugas</option>
                    <?php foreach ($officers as $officer => $name): ?><option value="<?= (int) $officer ?>"><?= esc($name) ?></option><?php endforeach ?>
                </select></label>
                <button class="btn btn-outline-primary" name="action" value="add">Tugaskan petugas</button>
            </form>
        <?php else: ?><p>Aktifkan akun petugas dari menu Pengguna untuk membuat penugasan.</p><?php endif ?>
    </section>
<?php endif ?>
<?= $this->endSection() ?>
