<?php $tableSurface = empty($embedded) ? 'surface ' : ''; ?>
<?php if (!$orders): ?>
  <div class="<?= $tableSurface ?>empty">Belum ada pesanan.</div>
<?php else: ?>
  <div class="<?= $tableSurface ?>p-0 table-responsive data-table"><table class="table align-middle mb-0">
    <thead><tr><th>Pesanan</th><th>Tanggal</th><?php if ($admin): ?><th>Penerima</th><?php endif ?><th>Status</th><th>Pembayaran</th><th>Total</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
    <tbody>
      <?php foreach ($orders as $order): ?>
        <tr>
          <th scope="row"><?= order_code($order['id']) ?></th>
          <td><?= tea_date($order['created_at']) ?></td>
          <?php if ($admin): ?><td><?= esc($order['recipient']) ?></td><?php endif ?>
          <td><span class="status-pill <?= esc($order['status'], 'attr') ?>"><?= esc(status_label($order['status'])) ?></span></td>
          <td><?= $order['paid_at'] ? 'Terbayar' : 'Belum dibayar' ?></td>
          <td><?= rupiah($order['total']) ?></td>
          <td><a href="<?= site_url('pesanan/' . $order['id']) ?>">Detail →</a></td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table></div>
<?php endif ?>
