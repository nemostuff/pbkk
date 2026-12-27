<?php
if ($pager->getPageCount() < 2) {
    return;
}

$pager->setSurroundCount(1);
?>
<nav class="page-navigation" aria-label="Navigasi halaman">
    <p class="page-summary">Menampilkan <?= (int) $pager->getPerPageStart() ?>–<?= (int) $pager->getPerPageEnd() ?> dari <?= (int) $pager->getTotal() ?> hasil</p>
    <ul class="page-controls">
        <?php if ($pager->hasPrevious()): ?>
            <li><a class="page-control" href="<?= esc($pager->getFirst(), 'attr') ?>" aria-label="Halaman pertama"><i class="bi bi-chevron-double-left" aria-hidden="true"></i></a></li>
        <?php endif ?>
        <?php if ($pager->hasPreviousPage()): ?>
            <li><a class="page-control" href="<?= esc($pager->getPreviousPage(), 'attr') ?>" aria-label="Halaman sebelumnya"><i class="bi bi-chevron-left" aria-hidden="true"></i><span class="page-direction">Sebelumnya</span></a></li>
        <?php endif ?>
        <?php foreach ($pager->links() as $link): ?>
            <li>
                <?php if ($link['active']): ?>
                    <span class="page-control" aria-current="page" aria-label="Halaman <?= esc($link['title'], 'attr') ?>"><?= esc($link['title']) ?></span>
                <?php else: ?>
                    <a class="page-control" href="<?= esc($link['uri'], 'attr') ?>" aria-label="Halaman <?= esc($link['title'], 'attr') ?>"><?= esc($link['title']) ?></a>
                <?php endif ?>
            </li>
        <?php endforeach ?>
        <?php if ($pager->hasNextPage()): ?>
            <li><a class="page-control" href="<?= esc($pager->getNextPage(), 'attr') ?>" aria-label="Halaman berikutnya"><span class="page-direction">Berikutnya</span><i class="bi bi-chevron-right" aria-hidden="true"></i></a></li>
        <?php endif ?>
        <?php if ($pager->hasNext()): ?>
            <li><a class="page-control" href="<?= esc($pager->getLast(), 'attr') ?>" aria-label="Halaman terakhir"><i class="bi bi-chevron-double-right" aria-hidden="true"></i></a></li>
        <?php endif ?>
    </ul>
</nav>
