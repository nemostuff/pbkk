<form action="<?= esc(site_url('logout'), 'attr') ?>" method="post">
    <?= csrf_field() ?>
    <button class="button button-outline" type="submit">Keluar</button>
</form>
