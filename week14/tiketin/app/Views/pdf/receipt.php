<!doctype html>
<html lang="id"><head><meta charset="utf-8"><style>
body{font:12px DejaVu Sans,sans-serif;color:#123b72}h1{border-bottom:2px solid #123b72;padding-bottom:10px}
</style></head><body>
<p><strong>TIKETIN</strong></p>
<h1>Bukti transaksi</h1>
<p><?= esc($booking['event_name']) ?> · <?= esc($booking['booking_code']) ?></p>
<p>Referensi: <?= esc($payment['payment_reference']) ?><br>Metode: <?= esc(\App\Services\PaymentService::METHODS[$payment['payment_method']]) ?><br>
    Status: <?= esc(status_label($payment['payment_status'])) ?><br>Nominal: <?= esc(rupiah($payment['amount'])) ?><br>
    Dibayar: <?= esc(tanggal($payment['paid_at'], true)) ?> WIB</p>
<p>Dokumen simulasi. Tidak ada dana yang dipindahkan.</p>
</body></html>
