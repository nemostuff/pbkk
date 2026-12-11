<div class="container page-space admin-dashboard">
  <header class="admin-page-heading">
    <div>
      <h1>Dashboard</h1>
      <p>Pantau pesanan, pendapatan, dan ketersediaan menu.</p>
    </div>
    <div class="admin-page-actions">
      <a class="btn btn-outline" href="<?= site_url('admin/laporan') ?>">Lihat laporan</a>
    </div>
  </header>

  <div class="metric-grid admin-metrics">
    <?php foreach ($counts as $label => $number): ?>
      <div class="surface metric"><span><?= esc($label) ?></span><strong><?= esc((string) $number) ?></strong></div>
    <?php endforeach ?>
  </div>

  <div class="admin-dashboard-grid">
    <section class="admin-panel" aria-labelledby="dashboard-orders">
      <header class="admin-panel-heading">
        <h2 id="dashboard-orders">Pesanan terbaru</h2><a href="<?= site_url('admin/pesanan') ?>">Semua pesanan <span aria-hidden="true">→</span></a>
      </header>
      <?= view('food/order_table', ['orders' => $orders, 'admin' => $admin, 'embedded' => true]) ?>
    </section>
    <section class="admin-panel" aria-labelledby="dashboard-bestsellers">
      <header class="admin-panel-heading"><h2 id="dashboard-bestsellers">Menu terlaris</h2></header>
      <?php if ($bestseller): ?>
        <ul class="admin-ranking list-unstyled mb-0">
          <?php foreach ($bestseller as $entry): ?><li><span><?= esc($entry['item_name']) ?></span><strong><?= $entry['units'] ?> item</strong></li><?php endforeach ?>
        </ul>
      <?php else: ?>
        <p class="admin-panel-empty">Data muncul setelah pesanan selesai.</p>
      <?php endif ?>
    </section>
  </div>
</div>
