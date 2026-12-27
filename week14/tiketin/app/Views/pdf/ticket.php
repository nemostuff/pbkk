<!doctype html>
<html lang="id"><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;color:#123b72;font-size:12px}header{background:#123b72;color:white;padding:18px}main{border:1px solid #123b72;padding:18px}img{width:165px;height:165px}
</style></head><body>
<header><strong>TIKETIN</strong> / E-TIKET</header>
<main>
    <h1><?= esc($ticket['event_name']) ?></h1>
    <p><?= esc(tanggal($ticket['event_date'])) ?> · <?= esc(substr($ticket['start_time'],0,5)) ?>–<?= esc(substr($ticket['end_time'],0,5)) ?> WIB<br><?= esc($ticket['venue']) ?></p>
    <p>Peserta: <?= esc($ticket['attendee_name']) ?><br>Email: <?= esc($ticket['attendee_email']) ?><br>Kategori: <?= esc($ticket['ticket_name']) ?></p>
    <p>Kode tiket: <?= esc($ticket['ticket_code']) ?><br>Pesanan: <?= esc($ticket['booking_code']) ?><br>Status: <?= esc(status_label($ticket['status'])) ?><br>Terbit: <?= esc(tanggal($ticket['issued_at'], true)) ?> WIB</p>
    <img src="<?= esc($image, 'attr') ?>" alt="Kode QR untuk check-in">
    <p>Tunjukkan kode QR kepada petugas saat tiba di lokasi.</p>
</main>
</body></html>
