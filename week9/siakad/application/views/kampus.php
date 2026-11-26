<?php if ($tentang): ?>
    <section class="sheet">
        <h2><?= html_escape($tentang['judul']) ?></h2>
        <p><?= nl2br(html_escape($tentang['isi'])) ?></p>
        <p class="mb-0"><?= html_escape($kampus['alamat'] ?? '') ?></p>
    </section>
<?php endif ?>
<section class="sheet">
    <h2>Informasi Kampus</h2>
    <?php if (!$informasi): ?><p>Belum ada informasi kampus.</p><?php endif ?>
    <?php foreach ($informasi as $item): ?>
        <article class="mt-4">
            <h3 class="h5"><?= html_escape($item['judul']) ?></h3>
            <time datetime="<?= html_escape($item['tanggal']) ?>"><?= html_escape($item['tanggal']) ?></time>
            <p><?= nl2br(html_escape($item['isi'])) ?></p>
        </article>
    <?php endforeach ?>
</section>
