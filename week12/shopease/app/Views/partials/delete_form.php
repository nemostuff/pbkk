<form method="post" action="<?= esc(site_url($action), 'attr') ?>" data-confirm="<?= esc($confirmation, 'attr') ?>">
    <?= csrf_field() ?>
    <button type="submit" class="button button-outline management-delete" aria-label="<?= esc($label, 'attr') ?>">Hapus</button>
</form>
