<div class="container page-space">
  <h1><?= esc($title) ?></h1>
  <?php if ($admin): ?>
  <form method="get" action="<?= site_url('admin/pesanan') ?>" class="surface filter-form">
    <label>Status<select name="status" class="form-select"><option value="">Semua status</option>
      <?php foreach (\App\Libraries\Orders::LABELS as $key => $label): ?><option value="<?= $key ?>" <?= $status === $key ? 'selected' : '' ?>><?= esc($label) ?></option><?php endforeach ?>
    </select></label>
    <label>Tanggal pesanan<input type="date" class="form-control" name="tanggal" value="<?= esc($date, 'attr') ?>"></label>
    <button type="submit" class="btn btn-primary">Filter</button>
    <a class="btn btn-outline" href="<?= site_url('admin/pesanan') ?>">Reset</a>
  </form>
  <?php endif ?>
  <?= view('food/order_table', compact('orders', 'admin')) ?>
  <?= view('food/pager') ?>
</div>
