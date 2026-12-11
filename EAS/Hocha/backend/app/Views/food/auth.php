<?php $path = ($register ?? false) ? 'daftar' : 'masuk'; ?>
<div class="container page-space auth-page">
  <section class="surface auth-card">
    <p class="eyebrow"><span></span> Akun Hōcha</p>
    <h1><?= esc($title) ?></h1>
    <form method="post" action="<?= site_url($path) ?>" class="stack">
      <?= csrf_field() ?>
      <?php if ($path === 'daftar'): ?>
        <label>Nama lengkap<input name="name" class="form-control" value="<?= old('name') ?>" required maxlength="80" autocomplete="name"></label>
      <?php endif ?>
      <label>Email<input name="email" type="email" class="form-control" value="<?= old('email') ?>" required maxlength="160" autocomplete="email"></label>
      <label>Kata sandi<input name="password" type="password" class="form-control" required minlength="<?= $path === 'daftar' ? 8 : 1 ?>" maxlength="72" autocomplete="<?= $path === 'daftar' ? 'new-password' : 'current-password' ?>"></label>
      <?php if ($path === 'daftar'): ?>
        <label>Nomor telepon<input name="phone" type="tel" class="form-control" value="<?= old('phone') ?>" required maxlength="16" autocomplete="tel" placeholder="081234567890"></label>
        <label>Alamat<textarea name="address" class="form-control" required minlength="10" maxlength="255" autocomplete="street-address"><?= old('address') ?></textarea></label>
      <?php endif ?>
      <button class="btn btn-primary" type="submit"><?= $path === 'daftar' ? 'Buat akun' : 'Masuk' ?></button>
    </form>
    <p class="auth-alt"><?= $path === 'daftar' ? 'Sudah punya akun?' : 'Belum punya akun?' ?> <a href="<?= site_url($path === 'daftar' ? 'masuk' : 'daftar') ?>"><?= $path === 'daftar' ? 'Masuk' : 'Daftar' ?></a></p>
  </section>
  <img class="auth-picture" src="<?= base_url('assets/images/hero.webp') ?>" alt="">
</div>
