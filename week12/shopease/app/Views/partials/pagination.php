<?php $pager->setSurroundCount(2); ?>
<?php if ($pager->hasPreviousPage() || $pager->hasNextPage()): ?>
    <nav class="management-pagination button-row mt-4" aria-label="Halaman hasil">
        <?php if ($pager->hasPreviousPage()): ?>
            <a class="button button-outline" href="<?= esc($pager->getPreviousPage(), 'attr') ?>">Sebelumnya</a>
        <?php endif ?>
        <?php foreach ($pager->links() as $link): ?>
            <a class="button <?= $link['active'] ? 'button-primary' : 'button-outline' ?>" href="<?= esc($link['uri'], 'attr') ?>"
                aria-label="Halaman <?= esc($link['title'], 'attr') ?>"<?= $link['active'] ? ' aria-current="page"' : '' ?>><?= esc($link['title']) ?></a>
        <?php endforeach ?>
        <?php if ($pager->hasNextPage()): ?>
            <a class="button button-outline" href="<?= esc($pager->getNextPage(), 'attr') ?>">Berikutnya</a>
        <?php endif ?>
    </nav>
<?php endif ?>
