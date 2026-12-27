<?= $this->extend('layouts/portal') ?>
<?= $this->section('workspace') ?>
<?php $route = session('role') . '/reports'; ?>
<form action="<?= site_url($route) ?>" class="filter-grid surface">
    <label>Jenis laporan<select class="form-select" name="type">
        <?php foreach (\App\Services\ReportService::TYPES as $key => $label): ?><option value="<?= $key ?>" <?= $filters['type'] === $key ? 'selected' : '' ?>><?= esc($label) ?></option><?php endforeach ?>
    </select></label>
    <label>Event<select class="form-select" name="event">
        <option value="">Semua event</option>
        <?php foreach ($events as $event): ?><option value="<?= (int) $event['id'] ?>" <?= (string) $event['id'] === $filters['event'] ? 'selected' : '' ?>><?= esc($event['event_name']) ?></option><?php endforeach ?>
    </select></label>
    <label>Kategori event<select class="form-select" name="category"><?= view('partials/category-options', ['categories' => $categories, 'query' => $filters]) ?></select></label>
    <label>Mulai tanggal<input class="form-control" type="date" name="from" value="<?= esc($filters['from'], 'attr') ?>"></label>
    <label>Sampai tanggal<input class="form-control" type="date" name="to" value="<?= esc($filters['to'], 'attr') ?>"></label>
    <label>Status pembayaran<select class="form-select" name="payment">
        <option value="">Semua status</option>
        <?php foreach (['Pending', 'Paid', 'Failed', 'Expired', 'Refunded'] as $status): ?><option value="<?= $status ?>" <?= $filters['payment'] === $status ? 'selected' : '' ?>><?= esc(status_label($status)) ?></option><?php endforeach ?>
    </select></label>
    <label>Kategori tiket<select class="form-select" name="ticket">
        <option value="">Semua tiket</option>
        <?php $eventNames = array_column($events, 'event_name', 'id'); ?>
        <?php foreach ($tickets as $ticket): ?><option value="<?= (int) $ticket['id'] ?>" <?= (string) $ticket['id'] === $filters['ticket'] ? 'selected' : '' ?>><?= esc($ticket['ticket_name'] . ' · ' . $eventNames[$ticket['event_id']]) ?></option><?php endforeach ?>
    </select></label>
    <label>Kehadiran<select class="form-select" name="attendance">
        <option value="">Semua kehadiran</option>
        <option value="present" <?= $filters['attendance'] === 'present' ? 'selected' : '' ?>>Hadir</option>
        <option value="absent" <?= $filters['attendance'] === 'absent' ? 'selected' : '' ?>>Belum check-in</option>
    </select></label>
    <button class="btn btn-primary">Terapkan filter</button>
</form>
<p>Filter kehadiran berlaku pada laporan peserta dan kehadiran. Nominal pembayaran tetap dihitung per transaksi utuh jika kategori tiket dipilih.</p>
<div class="actions mb-3">
    <a class="btn btn-outline-primary" href="<?= site_url("$route/pdf") . '?' . esc(http_build_query($filters), 'attr') ?>">Unduh PDF</a>
    <a class="btn btn-outline-primary" href="<?= site_url("$route/xlsx") . '?' . esc(http_build_query($filters), 'attr') ?>">Unduh Excel</a>
</div>
<dl class="price-list"><?php foreach ($totals as $label => $value): ?><div><dt><?= esc($label) ?></dt><dd><?= esc($value) ?></dd></div><?php endforeach ?></dl>
<?php if (!$rows): ?><p class="empty">Tidak ada data untuk kriteria ini. Ubah filter untuk melihat laporan lain.</p><?php endif ?>
<?php if ($rows): ?>
    <div class="table-responsive surface"><table class="table" data-datatable>
        <?= view('partials/report-table', ['fields' => $fields, 'rows' => $rows]) ?>
    </table></div>
<?php endif ?>
<?= $this->endSection() ?>
