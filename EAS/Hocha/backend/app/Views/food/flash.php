<?php foreach (['error' => 'danger', 'success' => 'success'] as $key => $variant): ?>
  <?php if (session()->getFlashdata($key)): ?>
    <div class="container messages"><div class="alert alert-<?= $variant ?>" role="alert"><?= esc(session()->getFlashdata($key)) ?></div></div>
  <?php endif ?>
<?php endforeach ?>
