<?= $this->extend('layouts/account') ?>
<?= $this->section('account') ?>
    <p class="muted">Selamat datang kembali di ShopEase.</p>
    <?= $this->include('auth/alerts') ?>
    <form action="<?= esc(site_url('login'), 'attr') ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <?= view('auth/field', [
            'field' => 'email', 'label' => 'Email', 'type' => 'email', 'autocomplete' => 'username',
            'maxLength' => 100, 'required' => true, 'values' => $values, 'errors' => $errors,
        ]) ?>
        <?= view('auth/field', [
            'field' => 'password', 'label' => 'Kata sandi', 'type' => 'password', 'autocomplete' => 'current-password',
            'required' => true, 'errors' => $errors,
        ]) ?>
        <button class="button button-primary w-100" type="submit">Masuk</button>
    </form>
    <p class="account-switch">Belum punya akun? <a href="<?= esc(site_url('register'), 'attr') ?>">Daftar</a></p>
<?= $this->endSection() ?>
