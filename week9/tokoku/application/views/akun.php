<section class="sheet form-sheet">
    <?= form_open($daftar ? 'akun/daftar' : 'akun/login') ?>
    <?php if ($daftar): ?>
        <div class="form-group">
            <label for="nama">Nama</label>
            <input class="form-control" id="nama" name="nama" required maxlength="100" autocomplete="name" value="<?= set_value('nama') ?>">
        </div>
    <?php endif ?>
    <div class="form-group">
        <label for="username">Username</label>
        <input class="form-control" id="username" name="username" required maxlength="60" autocomplete="username" value="<?= set_value('username') ?>">
    </div>
    <div class="form-group">
        <label for="password">Kata sandi</label>
        <input class="form-control" type="password" id="password" name="password" required maxlength="72" autocomplete="<?= $daftar ? 'new-password' : 'current-password' ?>">
        <?php if ($daftar): ?><small>Minimal 8 karakter.</small><?php endif ?>
    </div>
    <?php if ($daftar): ?>
        <div class="form-group">
            <label for="konfirmasi">Konfirmasi kata sandi</label>
            <input class="form-control" type="password" id="konfirmasi" name="konfirmasi" required maxlength="72" autocomplete="new-password">
        </div>
    <?php endif ?>
    <div class="actions">
        <button class="btn btn-primary"><?= $daftar ? 'Buat Akun' : 'Masuk' ?></button>
        <a class="btn btn-outline-primary" href="<?= site_url($daftar ? 'akun/login' : 'akun/daftar') ?>"><?= $daftar ? 'Sudah Punya Akun' : 'Daftar Akun' ?></a>
    </div>
    <?= form_close() ?>
</section>
