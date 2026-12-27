<?= $this->extend('layouts/portal') ?>
<?= $this->section('workspace') ?>
<form class="surface form-stack" method="post" action="<?= site_url('customer/profile') ?>">
    <?= csrf_field() ?>
    <label>Nama lengkap<input class="form-control" name="name" value="<?= esc($user['name'], 'attr') ?>" maxlength="120" required></label>
    <label>Email<input class="form-control" name="email" type="email" value="<?= esc($user['email'], 'attr') ?>" maxlength="190" required></label>
    <label>Telepon (opsional)<input class="form-control" name="phone" type="tel" value="<?= esc($user['phone'] ?? '', 'attr') ?>" maxlength="24"></label>
    <label>Kata sandi saat ini<input class="form-control" name="current_password" type="password" autocomplete="current-password" required></label>
    <label>Kata sandi baru (opsional)<input class="form-control" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72"></label>
    <label>Konfirmasi kata sandi baru<input class="form-control" name="confirmation" type="password" autocomplete="new-password" maxlength="72"></label>
    <button class="btn btn-primary">Simpan profil</button>
</form>
<h2 class="mt-4">Aktivitas terakhir</h2>
<ul><?php foreach ($logs as $log): ?><li><?= esc(tanggal($log['created_at'], true)) ?> WIB · <?= esc($log['description']) ?></li><?php endforeach ?></ul>
<?= $this->endSection() ?>
