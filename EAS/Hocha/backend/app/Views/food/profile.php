<div class="container page-space narrow">
  <h1><?= esc($title) ?></h1>
  <section class="surface">
    <form class="stack" action="<?= site_url(!empty($managed) ? 'admin/pengguna/' . $profile['id'] . '/simpan' : 'profil') ?>" method="post">
      <?= csrf_field() ?>
      <label>Email<input class="form-control" value="<?= esc($profile['email'], 'attr') ?>" readonly></label>
      <label>Nama<input name="name" class="form-control" value="<?= old('name', $profile['name']) ?>" required maxlength="80"></label>
      <label>Nomor telepon<input name="phone" type="tel" class="form-control" value="<?= old('phone', $profile['phone'] ?? '') ?>" required maxlength="16"></label>
      <label>Alamat<textarea name="address" class="form-control" required minlength="10" maxlength="255"><?= old('address', $profile['address'] ?? '') ?></textarea></label>
      <button type="submit" class="btn btn-primary align-self-start">Simpan profil</button>
    </form>
  </section>
</div>
