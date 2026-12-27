<?= $this->extend('layouts/portal') ?>
<?= $this->section('workspace') ?>
<p>Pengaturan ini berlaku untuk pesanan baru.</p>
<form class="surface form-stack" method="post" action="<?= site_url('admin/settings') ?>">
    <?= csrf_field() ?>
    <label>Biaya admin (Rp)<input class="form-control" required type="number" min="0" max="10000000" name="adminFee" value="<?= esc($settings['adminFee'], 'attr') ?>"></label>
    <label>Tenggat pembayaran (menit)<input class="form-control" required type="number" min="1" max="1440" name="paymentMinutes" value="<?= esc($settings['paymentMinutes'], 'attr') ?>"></label>
    <button class="btn btn-primary">Simpan pengaturan</button>
</form>
<?= $this->endSection() ?>
