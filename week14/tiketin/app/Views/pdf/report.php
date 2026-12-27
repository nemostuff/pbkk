<!doctype html>
<html lang="id"><head><meta charset="utf-8"><style>
body{font:11px DejaVu Sans,sans-serif;color:#17263b}h1{color:#123b72}table{border-collapse:collapse;width:100%;table-layout:fixed}th,td{padding:6px;border:1px solid #bac9d9;overflow-wrap:break-word;word-wrap:break-word}th{background:#123b72;color:white;text-align:left}
</style></head><body>
<p><strong>TIKETIN / LAPORAN</strong> · <?= esc(tanggal(date('Y-m-d H:i:s'), true)) ?> WIB</p>
<h1><?= esc($title) ?></h1>
<?php foreach ($totals as $label => $value): ?><p><?= esc($label) ?>: <strong><?= esc($value) ?></strong></p><?php endforeach ?>
<?php if ($rows): ?><table><?= view('partials/report-table', ['fields' => $fields, 'rows' => $rows]) ?></table>
<?php else: ?><p>Tidak ada catatan untuk filter yang dipilih.</p><?php endif ?>
</body></html>
