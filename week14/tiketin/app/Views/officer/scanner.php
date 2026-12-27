<?= $this->extend('layouts/portal') ?>
<?= $this->section('workspace') ?>
<?php $role = session('role'); ?>
<?php if (!$events): ?>
    <p class="empty">Belum ada event untuk akun ini. Hubungi admin untuk penugasan.</p>
<?php else: ?>
    <form class="surface filter-grid" action="<?= site_url($role . ($history ? '/check-ins' : '/scanner')) ?>">
        <label>Event<select class="form-select" name="event">
            <?php foreach ($events as $event): ?><option value="<?= (int) $event['id'] ?>" <?= (int) $event['id'] === $eventId ? 'selected' : '' ?>><?= esc($event['event_name']) ?> · <?= esc(tanggal($event['event_date'])) ?></option><?php endforeach ?>
        </select></label>
        <button class="btn btn-outline-primary">Pilih event</button>
    </form>
    <div class="metric-grid">
        <article class="surface metric"><span>Check-in berhasil</span><strong><?= (int) $counts['checked'] ?></strong></article>
        <article class="surface metric"><span>Tiket valid belum check-in</span><strong><?= (int) $counts['remaining'] ?></strong></article>
    </div>
    <?php if (!$history): ?>
        <section class="surface mt-4 scan-panel">
            <h2>Periksa tiket peserta</h2>
            <?php $result = session()->getFlashdata('scan'); ?>
            <?php if ($result): ?>
                <p class="notice notice-<?= $result['success'] ? 'success' : 'error' ?>" role="status"><?= esc($result['message']) ?><?= isset($result['attendee']) ? ': ' . esc($result['attendee']) : '' ?></p>
            <?php endif ?>
            <div class="actions">
                <button class="btn btn-outline-primary" type="button" id="start-camera"><i class="bi bi-camera-video" aria-hidden="true"></i> Buka kamera</button>
                <button class="btn btn-outline-primary" type="button" id="stop-camera" hidden>Tutup kamera</button>
            </div>
            <p id="camera-status" role="status"></p>
            <video id="qr-video" playsinline muted hidden></video>
            <form class="form-stack" method="post" action="<?= site_url($role . '/validate') ?>" id="validate-ticket">
                <?= csrf_field() ?><input type="hidden" name="event_id" value="<?= $eventId ?>">
                <label>Kode atau token tiket<input class="form-control" name="token" maxlength="64" autocomplete="off" required></label>
                <button class="btn btn-primary">Validasi tiket</button>
            </form>
        </section>
    <?php endif ?>
    <section class="surface mt-4">
        <h2><?= $history ? 'Riwayat kehadiran' : 'Check-in terbaru' ?></h2>
        <?php if (!$rows): ?><p>Belum ada peserta yang check-in untuk event ini.</p><?php endif ?>
        <ul class="clean-list">
            <?php foreach ($rows as $row): ?><li><strong><?= esc($row['attendee_name']) ?></strong><br><?= esc($row['ticket_code']) ?> · <?= esc(tanggal($row['checkin_time'], true)) ?> WIB</li><?php endforeach ?>
        </ul>
        <?php if (!$history): ?><a href="<?= site_url($role . '/check-ins') . '?event=' . $eventId ?>">Lihat riwayat check-in</a><?php endif ?>
    </section>
<?php endif ?>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<?php if (!$history && $events): ?><script type="module" src="<?= base_url('assets/js/scanner.js') ?>"></script><?php endif ?>
<?= $this->endSection() ?>
