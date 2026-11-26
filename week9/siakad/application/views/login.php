<section class="sheet form-sheet">
    <?= form_open('kampus/login') ?>
    <div class="form-group">
        <label for="username">Username</label>
        <input class="form-control" id="username" name="username" autocomplete="username" value="<?= set_value('username') ?>" required>
    </div>
    <div class="form-group">
        <label for="password">Kata sandi</label>
        <input class="form-control" type="password" id="password" name="password" autocomplete="current-password" required>
    </div>
    <button class="btn btn-primary">Masuk</button>
    <?= form_close() ?>
</section>
