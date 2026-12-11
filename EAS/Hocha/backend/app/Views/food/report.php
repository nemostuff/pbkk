<?php
$periodQuery = http_build_query(['dari' => $from, 'sampai' => $to]);
$metrics = [
    'Pesanan selesai' => $summary['orders'],
    'Penjualan menu' => rupiah($summary['subtotal']),
    'Ongkos kirim' => rupiah($summary['delivery']),
    'Total pendapatan' => rupiah($summary['total']),
];
?>
<div class="container page-space admin-report">
  <header class="admin-page-heading">
    <div>
      <h1>Laporan transaksi</h1>
      <p>Rekap pesanan selesai. Nominal berasal dari pesanan demo.</p>
    </div>
    <div class="admin-page-actions">
      <button type="button" class="btn btn-outline" data-print>Cetak</button>
      <a class="btn btn-primary" href="<?= esc(site_url('admin/laporan/csv') . '?' . $periodQuery, 'attr') ?>">Unduh CSV</a>
    </div>
  </header>

  <form class="surface report-filter" action="<?= site_url('admin/laporan') ?>" method="get" aria-label="Periode laporan">
    <label for="report-from">Dari tanggal
      <input id="report-from" type="date" name="dari" class="form-control" value="<?= esc($from, 'attr') ?>" required>
    </label>
    <label for="report-to">Sampai tanggal
      <input id="report-to" type="date" name="sampai" class="form-control" value="<?= esc($to, 'attr') ?>" required>
    </label>
    <button type="submit" class="btn btn-outline">Terapkan</button>
  </form>

  <div class="metric-grid admin-metrics">
    <?php foreach ($metrics as $label => $value): ?>
      <div class="surface metric<?= $label === 'Total pendapatan' ? ' metric-total' : '' ?>"><span><?= $label ?></span><strong><?= $value ?></strong></div>
    <?php endforeach ?>
  </div>

  <section class="admin-panel report-transactions" aria-labelledby="report-transactions">
    <header class="admin-panel-heading">
      <h2 id="report-transactions">Detail transaksi</h2>
      <p><?= esc(date('d/m/Y', strtotime($from))) ?> – <?= esc(date('d/m/Y', strtotime($to))) ?></p>
    </header>
    <div class="table-responsive data-table"><table class="table align-middle mb-0">
      <thead><tr><th scope="col">Pesanan</th><th scope="col">Waktu selesai</th><th scope="col">Jenis</th><th scope="col" class="text-end">Subtotal</th><th scope="col" class="text-end">Ongkir</th><th scope="col" class="text-end">Total</th></tr></thead>
      <tbody>
        <?php if (!$rows): ?><tr><td colspan="6" class="report-empty">Tidak ada pesanan selesai dalam periode ini.</td></tr><?php endif ?>
        <?php foreach ($rows as $order): ?>
          <tr>
            <th scope="row"><a href="<?= site_url('pesanan/' . $order['id']) ?>"><?= order_code($order['id']) ?></a></th>
            <td><?= tea_date($order['completed_at']) ?></td>
            <td><?= esc(\App\Libraries\Orders::FULFILLMENT_LABELS[$order['fulfillment']]) ?></td>
            <td class="text-end"><?= rupiah($order['subtotal']) ?></td>
            <td class="text-end"><?= rupiah($order['delivery_fee']) ?></td>
            <td class="text-end fw-semibold"><?= rupiah($order['total']) ?></td>
          </tr>
        <?php endforeach ?>
      </tbody>
    </table></div>
  </section>
</div>
