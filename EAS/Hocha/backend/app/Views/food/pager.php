<?php
$pager = service('pager');
$pageTotal = $pager->getPageCount();
$currentPage = $pager->getCurrentPage();
$fragment = isset($fragment) ? '#' . $fragment : '';
?>
<?php if ($pageTotal > 1): ?>
<nav class="page-links" aria-label="Halaman hasil">
  <?php if ($currentPage > 1): ?><a class="btn btn-outline" href="<?= esc($pager->getPageURI($currentPage - 1) . $fragment, 'attr') ?>">← Sebelumnya</a><?php endif ?>
  <span>Halaman <?= $currentPage ?> dari <?= $pageTotal ?></span>
  <?php if ($currentPage < $pageTotal): ?><a class="btn btn-outline" href="<?= esc($pager->getPageURI($currentPage + 1) . $fragment, 'attr') ?>">Berikutnya →</a><?php endif ?>
</nav>
<?php endif ?>
