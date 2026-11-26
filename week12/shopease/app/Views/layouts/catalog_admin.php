<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="store-container page-space management">
    <?= $this->include('partials/management_nav') ?>
    <?= $this->include('partials/management_alerts') ?>
    <?= $this->renderSection('management') ?>
</section>
<?= $this->endSection() ?>
