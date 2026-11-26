<section class="sheet">
<?php if ($row): ?>
    <h2><?= html_escape($row['subjek']) ?></h2>
    <p><?= html_escape($row['nama'].' · '.$row['email'].' · '.$row['dibuat']) ?></p>
    <p><?= nl2br(html_escape($row['isi'])) ?></p>
    <?php if ($row['dibalas']): ?>
        <h3 class="h5">Balasan terkirim</h3>
        <p><?= nl2br(html_escape($row['balasan'])) ?></p>
    <?php else: ?>
        <?= form_open('admin/pesan/'.$row['id'], ['class' => 'form-sheet']) ?>
        <div class="form-group">
            <label for="balasan">Balasan email</label>
            <textarea class="form-control" id="balasan" name="balasan" rows="5" required><?= set_value('balasan') ?></textarea>
        </div>
        <button class="btn btn-primary">Kirim Balasan</button>
        <?= form_close() ?>
    <?php endif ?>
    <a class="btn btn-outline-primary mt-3" href="<?= site_url('admin/pesan') ?>">Kembali</a>
<?php else: ?>
    <?php if (!$rows): ?><p>Belum ada pesan.</p><?php endif ?>
    <ul class="list-group list-group-flush">
    <?php foreach ($rows as $item): ?>
        <li class="list-group-item">
            <a href="<?= site_url('admin/pesan/'.$item['id']) ?>"><?= html_escape($item['subjek']) ?></a>
            <p class="mb-0"><?= html_escape($item['nama'].' · '.$item['dibuat']) ?> | <?= $item['dibalas'] ? 'Dibalas' : 'Belum dibalas' ?></p>
        </li>
    <?php endforeach ?>
    </ul>
<?php endif ?>
</section>
