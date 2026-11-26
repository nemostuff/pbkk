<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="store-container page-space">
    <div class="row justify-content-center">
        <div class="col-md-8 col-xl-6">
            <div class="account-panel contact-form">
                <h1><?= esc($title) ?></h1>
                <?= $this->renderSection('account') ?>
                <a class="button button-outline" href="<?= esc(site_url('/'), 'attr') ?>">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
