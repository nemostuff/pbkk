<?= $this->extend('layouts/site') ?>
<?= $this->section('main') ?>
<section class="frame section-space auth-grid">
    <div class="auth-intro">
        <i class="bi bi-ticket-perforated" aria-hidden="true"></i>
        <h2>Tiketmu siap saat kamu tiba.</h2>
        <p>Simpan pesanan dan e-tiket di satu tempat. Tunjukkan QR saat masuk ke event.</p>
    </div>
    <div class="surface">
        <h1><?= $register ? 'Buat akun' : 'Masuk' ?></h1>
        <form class="form-stack" method="post" action="<?= site_url($register ? 'auth/register' : 'auth/login') ?>">
            <?= csrf_field() ?>
            <?php if ($register): ?><label>Nama lengkap<input class="form-control" name="name" maxlength="120" autocomplete="name" required></label><?php endif ?>
            <label>Email<input class="form-control" name="email" type="email" maxlength="190" autocomplete="email" required></label>
            <?php if ($register): ?><label>Telepon (opsional)<input class="form-control" name="phone" type="tel" maxlength="24" autocomplete="tel"></label><?php endif ?>
            <label>Kata sandi<?= $register ? ' (minimal 8 karakter)' : '' ?><input class="form-control" name="password" type="password" minlength="<?= $register ? 8 : 1 ?>" maxlength="72" autocomplete="<?= $register ? 'new-password' : 'current-password' ?>" required></label>
            <?php if ($register): ?><label>Konfirmasi kata sandi<input class="form-control" name="confirmation" type="password" autocomplete="new-password" required></label><?php endif ?>
            <?php if ($register): ?><p class="mb-0">Gunakan data fiktif untuk demo ini. Baca <a href="<?= site_url('ketentuan-demo') ?>">ketentuan dan privasi</a>.</p><?php endif ?>
            <button class="btn btn-primary"><?= $register ? 'Daftar' : 'Masuk' ?></button>
        </form>
        <p class="mt-3 mb-0"><?= $register ? 'Sudah punya akun?' : 'Belum punya akun?' ?>
            <a href="<?= site_url($register ? 'login' : 'register') ?>"><?= $register ? 'Masuk' : 'Daftar' ?></a></p>
    </div>
</section>
<?= $this->endSection() ?>
