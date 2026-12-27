<?php foreach (['success' => 'status', 'error' => 'alert'] as $kind => $role): ?>
    <?php if ($message = session()->getFlashdata($kind)): ?>
        <div class="frame flash-wrap"><p class="notice notice-<?= esc($kind) ?>" role="<?= esc($role) ?>"><?= esc($message) ?></p></div>
    <?php endif ?>
<?php endforeach ?>
