<?= $this->extend('layouts/portal') ?>
<?= $this->section('workspace') ?>
<p>Penjualan, reservasi, dan kehadiran untuk event yang dapat kamu kelola.</p>
<?php
$featuredKey = 'Pendapatan terverifikasi';
$statGridKeys = ['Tiket terjual', 'Pesanan menunggu', 'Pesanan lunas', 'Check-in berhasil'];
$ledgerKeys = array_diff(array_keys($stats), array_merge([$featuredKey], $statGridKeys));
$mainLabel = array_key_first($charts);
$mainSeries = $mainLabel !== null ? $charts[$mainLabel] : [];
if ($mainLabel !== null) {
    unset($charts[$mainLabel]);
}
$formatPointLabel = static fn (string $label): string => preg_match('/^\d{4}-\d{2}-\d{2}$/', $label) ? tanggal($label) : status_label($label);
$formatPointValue = static fn (string $chart, int|string $value): string => str_contains($chart, 'Pendapatan') ? rupiah($value) : (string) $value;
?>
<section class="stats-layout" aria-label="Ringkasan utama">
    <article class="surface stat-feature">
        <span><?= esc($featuredKey) ?></span>
        <strong><?= esc($stats[$featuredKey] ?? 'Rp0') ?></strong>
    </article>
    <div class="stat-grid">
        <?php foreach ($statGridKeys as $label): ?>
            <article class="surface metric"><span><?= esc($label) ?></span><strong><?= esc($stats[$label] ?? 0) ?></strong></article>
        <?php endforeach ?>
    </div>
</section>
<?php if ($ledgerKeys): ?>
    <dl class="stat-ledger">
        <?php foreach ($ledgerKeys as $label): ?>
            <div><dt><?= esc($label) ?></dt><dd><?= esc($stats[$label]) ?></dd></div>
        <?php endforeach ?>
    </dl>
<?php endif ?>
<?php if ($mainLabel !== null): ?>
    <section class="surface chart-panel mt-4">
        <h2><?= esc($mainLabel) ?></h2>
        <?php if ($mainSeries): ?>
            <div class="chart-box"><canvas role="img" aria-label="<?= esc($mainLabel, 'attr') ?>" data-chart="<?= esc(json_encode($mainSeries, JSON_INVALID_UTF8_SUBSTITUTE), 'attr') ?>" data-chart-label="<?= esc($mainLabel, 'attr') ?>"></canvas></div>
            <details><summary>Lihat angka</summary>
                <ul class="clean-list">
                    <?php foreach ($mainSeries as $point): ?><li><?= esc($formatPointLabel($point['label'])) ?> · <?= esc($formatPointValue($mainLabel, $point['total'])) ?></li><?php endforeach ?>
                </ul>
            </details>
        <?php else: ?><p>Belum ada transaksi untuk grafik ini.</p><?php endif ?>
    </section>
<?php endif ?>
<?php if ($charts): ?>
    <section class="series-panel mt-4" aria-label="Ringkasan data lainnya">
        <?php foreach ($charts as $label => $series): ?>
            <article class="surface series-card">
                <h2><?= esc($label) ?></h2>
                <?php if ($series): ?>
                    <?php $max = max(1, max(array_map(static fn ($point) => (int) $point['total'], $series))); ?>
                    <ul class="bar-list">
                        <?php foreach ($series as $point): ?>
                            <li>
                                <span class="bar-label"><?= esc($formatPointLabel($point['label'])) ?></span>
                                <span class="bar-value"><?= esc($formatPointValue($label, $point['total'])) ?></span>
                                <span class="bar-track" aria-hidden="true"><span class="bar-fill" style="width: <?= (int) round((int) $point['total'] / $max * 100) ?>%"></span></span>
                            </li>
                        <?php endforeach ?>
                    </ul>
                <?php else: ?><p>Belum ada transaksi untuk grafik ini.</p><?php endif ?>
            </article>
        <?php endforeach ?>
    </section>
<?php endif ?>
<section class="charts mt-4">
    <?php foreach (['Pesanan terakhir' => $recent, 'Event populer' => $popular, 'Event mendatang' => $upcoming, 'Check-in terakhir' => $checkIns] as $heading => $entries): ?>
        <article class="surface">
            <h2><?= esc($heading) ?></h2>
            <?php if (!$entries): ?><p>Belum ada catatan.</p><?php endif ?>
            <ul class="clean-list">
                <?php foreach ($entries as $entry): ?>
                    <li><strong><?= esc($entry['event_name']) ?></strong><br>
                        <?php if (isset($entry['booking_code'])): ?><?= esc($entry['booking_code']) ?> · <?= esc(status_label($entry['status'])) ?>
                        <?php elseif (isset($entry['total'])): ?><?= esc($entry['total']) ?> tiket terjual
                        <?php elseif (isset($entry['event_date'])): ?><?= esc(tanggal($entry['event_date'])) ?>
                        <?php else: ?><?= esc($entry['attendee_name']) ?> · <?= esc(tanggal($entry['checkin_time'], true)) ?> WIB
                        <?php endif ?>
                    </li>
                <?php endforeach ?>
            </ul>
        </article>
    <?php endforeach ?>
</section>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script defer src="<?= base_url('assets/vendor/chart.umd.min.js') ?>"></script>
<script defer src="<?= base_url('assets/js/dashboard.js') ?>"></script>
<?= $this->endSection() ?>
