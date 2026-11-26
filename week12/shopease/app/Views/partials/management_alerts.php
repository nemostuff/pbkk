<?php if ($success = session()->getFlashdata('success')): ?>
    <p class="notice" role="status"><?= esc($success) ?></p>
<?php endif ?>
<?php if ($error = session()->getFlashdata('error')): ?>
    <p class="notice form-error" role="alert"><?= esc($error) ?></p>
<?php endif ?>
<?php if (session()->getFlashdata('errors')): ?>
    <p class="notice form-error" role="alert">Periksa kolom yang ditandai.</p>
<?php endif ?>
