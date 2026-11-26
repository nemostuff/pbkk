<p>Ringkasan data akademik saat ini.</p>
<div class="stats">
<?php foreach ($jumlah as $key => [$label, $count]): ?>
    <a class="sheet stat" href="<?= site_url('admin/data/'.$key) ?>">
        <?= html_escape($label) ?>
        <strong><?= (int) $count ?></strong>
    </a>
<?php endforeach ?>
</div>
