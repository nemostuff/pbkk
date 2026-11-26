<section class="sheet form-sheet">
    <?php if ($kampus): ?><p>Alamat kampus: <?= html_escape($kampus['alamat']) ?></p><?php endif ?>
    <?= form_open('kampus/kontak') ?>
    <?php foreach (['nama' => 'Nama', 'email' => 'Email', 'subjek' => 'Subjek'] as $key => $text): ?>
        <div class="form-group">
            <label for="<?= $key ?>"><?= $text ?></label>
            <input class="form-control" type="<?= $key === 'email' ? 'email' : 'text' ?>" id="<?= $key ?>" name="<?= $key ?>" value="<?= set_value($key) ?>" maxlength="160" required>
        </div>
    <?php endforeach ?>
    <div class="form-group">
        <label for="isi">Pesan</label>
        <textarea class="form-control" id="isi" name="isi" rows="5" maxlength="8000" required><?= set_value('isi') ?></textarea>
    </div>
    <button class="btn btn-primary">Kirim Pesan</button>
    <?= form_close() ?>
</section>
