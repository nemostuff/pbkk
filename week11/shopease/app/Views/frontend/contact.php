<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="store-container page-space">
    <header class="page-intro">
        <p class="eyebrow">Bantuan ShopEase</p>
        <h1>Kontak</h1>
        <p>Lihat contoh kanal bantuan dan coba cara kerja validasi formulir.</p>
    </header>
    <div class="contact-layout">
        <aside class="about-note" aria-labelledby="contact-info">
            <span class="tile-icon"><?= shop_icon('chat-dots') ?></span>
            <h2 id="contact-info">Informasi kontak demo</h2>
            <dl>
                <dt>Email contoh</dt>
                <dd>halo@shopease.example</dd>
                <dt>Lokasi contoh</dt>
                <dd>Surabaya, Indonesia</dd>
            </dl>
            <p>Alamat email ini hanya contoh dan tidak menerima pesan.</p>
        </aside>
        <form class="contact-form" action="<?= esc(site_url('contact'), 'attr') ?>" method="post" aria-describedby="contact-note">
            <h2>Formulir kontak</h2>
            <p id="contact-note" class="notice">Formulir ini hanya untuk menguji validasi. Pesan tidak dikirim atau disimpan. Gunakan data contoh.</p>
            <?php if ($checked): ?>
                <p class="notice" role="status">Isian memenuhi aturan validasi. Tidak ada pesan yang dikirim atau disimpan.</p>
            <?php elseif ($errors !== []): ?>
                <p class="form-error" role="alert">Periksa kembali isian yang ditandai di bawah ini.</p>
            <?php endif ?>
            <?= csrf_field() ?>
            <?php foreach ([
                'name' => ['Nama', 'text', 2, 80],
                'email' => ['Email', 'email', 0, 120],
                'subject' => ['Subjek', 'text', 3, 120],
                'message' => ['Pesan', 'textarea', 10, 2000],
            ] as $key => [$label, $type, $min, $max]): ?>
                <?php
                $error = isset($errors[$key]);
                $errorAttributes = $error ? ' aria-invalid="true" aria-describedby="error-' . esc($key, 'attr') . '"' : '';
                ?>
                <div class="form-field">
                    <label for="contact-<?= esc($key, 'attr') ?>"><?= esc($label) ?></label>
                    <?php if ($type === 'textarea'): ?>
                        <textarea id="contact-<?= esc($key, 'attr') ?>" name="<?= esc($key, 'attr') ?>" rows="4" minlength="<?= esc($min) ?>" maxlength="<?= esc($max) ?>" required<?= $errorAttributes ?>><?= esc($values[$key] ?? '') ?></textarea>
                    <?php else: ?>
                        <input id="contact-<?= esc($key, 'attr') ?>" name="<?= esc($key, 'attr') ?>" type="<?= esc($type, 'attr') ?>" value="<?= esc($values[$key] ?? '', 'attr') ?>" minlength="<?= esc($min) ?>" maxlength="<?= esc($max) ?>" required<?= $errorAttributes ?>>
                    <?php endif ?>
                    <?php if ($error): ?>
                        <p class="form-error" id="error-<?= esc($key, 'attr') ?>"><?= esc($errors[$key]) ?></p>
                    <?php endif ?>
                </div>
            <?php endforeach ?>
            <button type="submit" class="button button-primary">Periksa Isian</button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
