<?= $this->extend('layouts/account') ?>
<?= $this->section('account') ?>
    <p class="muted">Buat akun pelanggan ShopEase.</p>
    <?= $this->include('auth/alerts') ?>
    <form action="<?= esc(site_url('register'), 'attr') ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <?php
        $fields = [
            ['name', 'Nama lengkap', 'text', 'name', 100, true, null],
            ['email', 'Email', 'email', 'email', 100, true, null],
            ['phone', 'Nomor telepon (opsional)', 'tel', 'tel', 20, false, null],
            ['address', 'Alamat (opsional)', 'textarea', 'street-address', 2000, false, null],
            ['password', 'Kata sandi', 'password', 'new-password', null, true, 'Minimal 8 karakter, maksimal 72 byte.'],
            ['password_confirm', 'Konfirmasi kata sandi', 'password', 'new-password', null, true, null],
        ];
        ?>
        <?php foreach ($fields as [$field, $label, $type, $autocomplete, $maxLength, $required, $hint]): ?>
            <?= view('auth/field', compact('field', 'label', 'type', 'autocomplete', 'maxLength', 'required', 'hint', 'values', 'errors')) ?>
        <?php endforeach ?>
        <button class="button button-primary w-100" type="submit">Daftar</button>
    </form>
    <p class="account-switch">Sudah punya akun? <a href="<?= esc(site_url('login'), 'attr') ?>">Masuk</a></p>
<?= $this->endSection() ?>
