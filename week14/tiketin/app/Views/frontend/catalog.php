<?= $this->extend('layouts/site') ?>
<?= $this->section('main') ?>
<?php if ($home): ?>
    <section class="hero">
        <div class="frame hero-layout">
            <div class="hero-copy">
                <p class="hero-note">Tiket event dengan e-tiket QR</p>
                <h1>Pesan tiket event, tunjukkan QR saat datang.</h1>
                <p>Konser, lokakarya, hingga pertemuan komunitas. Pilih acaramu dan bawa e-tiket saat datang.</p>
            </div>
            <?php if (!empty($events[0])): ?>
                <a class="hero-poster" href="<?= site_url('events/' . $events[0]['slug']) ?>">
                    <img src="<?= esc(poster($events[0]['poster']), 'attr') ?>" alt="" width="720" height="415">
                    <span><i class="bi bi-ticket-perforated" aria-hidden="true"></i> <?= esc($events[0]['event_name']) ?></span>
                </a>
            <?php endif ?>
            <form class="finder surface" action="<?= site_url('events') ?>">
                <label>Nama event<input class="form-control" type="search" name="q" placeholder="Misalnya: Jazz di Halaman"></label>
                <label>Kategori<select class="form-select" name="category"><?= $this->include('partials/category-options') ?></select></label>
                <button class="btn btn-primary"><i class="bi bi-search" aria-hidden="true"></i> Cari event</button>
            </form>
        </div>
    </section>
    <section class="frame section-space category-section" id="kategori">
        <h2>Pilih kategori</h2>
        <div class="category-links">
            <?php $icons = ['easel', 'music-note-beamed', 'mortarboard', 'palette', 'people'] ?>
            <?php foreach ($categories as $index => $category): ?>
                <a class="category-card" href="<?= site_url('events') . '?category=' . (int) $category['id'] ?>">
                    <span class="category-icon" aria-hidden="true"><i class="bi bi-<?= $icons[$index % count($icons)] ?>"></i></span>
                    <span class="category-label"><?= esc($category['category_name']) ?></span>
                </a>
            <?php endforeach ?>
        </div>
    </section>
    <?php if ($popular): ?>
        <section class="frame section-space">
            <h2>Event populer</h2>
            <div class="event-grid"><?php foreach ($popular as $event): ?><?= view('partials/event-card', ['event' => $event]) ?><?php endforeach ?></div>
        </section>
    <?php endif ?>
<?php endif ?>
<section class="frame section-space">
    <?php if ($home): ?>
        <div class="section-heading"><h2>Event mendatang</h2><a class="btn btn-outline-primary" href="<?= site_url('events') ?>">Lihat semua event</a></div>
    <?php else: ?>
        <h1>Jelajahi event</h1>
        <form class="filter-grid surface" action="<?= site_url('events') ?>">
            <label>Nama event<input class="form-control" type="search" name="q" value="<?= esc($query['q'], 'attr') ?>"></label>
            <label>Kategori<select class="form-select" name="category"><?= $this->include('partials/category-options') ?></select></label>
            <label>Lokasi<input class="form-control" name="location" value="<?= esc($query['location'], 'attr') ?>"></label>
            <label>Tanggal<input class="form-control" type="date" name="date" value="<?= esc($query['date'], 'attr') ?>"></label>
            <label>Harga maksimal (Rp)<input class="form-control" type="number" min="0" name="price" value="<?= esc($query['price'], 'attr') ?>"></label>
            <label>Urutkan<select class="form-select" name="sort">
                <option value="">Tanggal terdekat</option>
                <option value="price" <?= $query['sort'] === 'price' ? 'selected' : '' ?>>Harga terendah</option>
                <option value="popular" <?= $query['sort'] === 'popular' ? 'selected' : '' ?>>Tiket terjual</option>
            </select></label>
            <button class="btn btn-primary">Terapkan filter</button>
            <a class="btn btn-outline-primary" href="<?= site_url('events') ?>">Hapus filter</a>
        </form>
    <?php endif ?>
    <?php if (!$events): ?><p class="empty">Belum ada event yang cocok. Ubah kata kunci atau hapus filter untuk melihat event lain.</p><?php endif ?>
    <div class="event-grid"><?php foreach ($events as $event): ?><?= view('partials/event-card', ['event' => $event]) ?><?php endforeach ?></div>
    <?= $pager ?? '' ?>
</section>
<?php if ($home): ?>
    <section class="frame section-space how">
        <div><h2>Cara memesan tiket</h2><p>Cek harga, kuota, dan jadwal sebelum pesan. Semua e-tiket tersimpan di akunmu.</p><a class="btn btn-primary" href="<?= site_url('events') ?>">Cari event untuk dipesan</a></div>
        <ol>
            <li><strong>Pilih event dan tiket.</strong> Isi nama serta email setiap peserta.</li>
            <li><strong>Periksa ringkasan dan selesaikan pembayaran.</strong> Perhatikan tenggat yang tercantum pada pesanan.</li>
            <li><strong>Buka Tiket Saya.</strong> Unduh PDF atau tunjukkan QR di pintu masuk.</li>
        </ol>
    </section>
<?php endif ?>
<?= $this->endSection() ?>
