<?= $this->extend('layouts/portal') ?>
<?= $this->section('workspace') ?>
<div class="section-heading">
    <p>Kelola <?= esc(mb_strtolower($title)) ?> di TIKETIN.</p>
    <a class="btn btn-primary" href="<?= site_url($path . '/new') ?>">Tambah <?= esc(mb_strtolower($title)) ?></a>
</div>
<form class="filter-grid surface">
    <label>Cari nama<input class="form-control" name="q" type="search" value="<?= esc(is_string(service('request')->getGet('q')) ? service('request')->getGet('q') : '', 'attr') ?>"></label>
    <?php if ($resource === 'users'): ?>
        <label>Peran<select class="form-select" name="role">
            <option value="">Semua peran</option>
            <?php foreach (['admin' => 'Super Admin', 'organizer' => 'Penyelenggara', 'officer' => 'Petugas', 'customer' => 'Pelanggan'] as $value => $label): ?>
                <option value="<?= $value ?>" <?= service('request')->getGet('role') === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
            <?php endforeach ?>
        </select></label>
        <label>Status<select class="form-select" name="status">
            <option value="">Semua status</option>
            <?php foreach (['active', 'inactive'] as $value): ?>
                <option value="<?= $value ?>" <?= service('request')->getGet('status') === $value ? 'selected' : '' ?>><?= esc(status_label($value)) ?></option>
            <?php endforeach ?>
        </select></label>
    <?php endif ?>
    <button class="btn btn-outline-primary">Cari</button>
</form>
<?php if (!$rows): ?><p class="empty">Tidak ada data. Ubah pencarian atau tambah data baru.</p><?php endif ?>
<div class="table-responsive surface">
    <table class="table align-middle">
        <thead><tr><th>Nama</th><th>Rincian</th><th>Status</th><th>Tindakan</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <th scope="row"><?= esc($row[$name]) ?></th>
                <td>
                    <?php if ($resource === 'users'): ?><?= esc($row['email']) ?> · <?= esc($row['role_name']) ?>
                    <?php elseif ($resource === 'events'): ?><?= esc(tanggal($row['event_date'])) ?> · <?= esc($row['venue']) ?>
                    <?php elseif ($resource === 'tickets'): ?><?= esc($row['event_name']) ?> · <?= esc(rupiah($row['price'])) ?><br>Kuota <?= esc($row['quota']) ?> · Reservasi <?= esc($row['reserved_qty']) ?> · Terjual <?= esc($row['sold_qty']) ?>
                    <?php else: ?><?= esc($row['description']) ?>
                    <?php endif ?>
                </td>
                <td><?= isset($row['status']) ? esc(status_label($row['status'])) : 'Tidak berlaku' ?></td>
                <td><div class="actions">
                    <a class="btn btn-outline-primary" href="<?= site_url($path . '/' . $row['id']) ?>" aria-label="<?= esc('Edit ' . $row[$name], 'attr') ?>">Edit</a>
                    <?php if (!in_array($row['status'] ?? '', ['archived', 'inactive'], true)): ?>
                        <form method="post" action="<?= site_url($path . '/' . $row['id']) ?>" data-confirm="Terapkan perubahan ini?">
                            <?= csrf_field() ?><input type="hidden" name="_method" value="DELETE">
                            <button class="btn btn-outline-danger"><?= match ($resource) { 'categories' => 'Hapus', 'events' => 'Arsipkan', default => 'Nonaktifkan' } ?></button>
                        </form>
                    <?php endif ?>
                </div></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $pager ?>
<?= $this->endSection() ?>
