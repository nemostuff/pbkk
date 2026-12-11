<div class="container page-space">
  <div class="heading-split"><h1><?= esc($title) ?></h1><a class="btn btn-primary" href="<?= site_url("admin/$type/baru") ?>">+ Tambah <?= esc($type) ?></a></div>
  <?php $menu = $type === 'menu'; ?>
  <div class="surface p-0 table-responsive data-table"><table class="table align-middle mb-0">
    <thead><tr><th>Nama</th><th>Deskripsi</th><?php if ($menu): ?><th>Kategori</th><th>Harga</th><th>Status</th><?php else: ?><th>Jumlah menu</th><?php endif ?><th>Aksi</th></tr></thead>
    <tbody>
      <?php if (!$rows): ?><tr><td colspan="<?= $menu ? 6 : 4 ?>">Belum ada data.</td></tr><?php endif ?>
      <?php foreach ($rows as $row): ?>
        <tr>
          <th scope="row"><?php if ($menu): ?><img class="table-photo" src="<?= esc(tea_photo($row), 'attr') ?>" alt=""><?php endif ?> <?= esc($row['name']) ?></th>
          <td><?= esc($row['description']) ?></td>
          <?php if ($menu): ?>
            <td><?= esc($row['category']) ?></td><td><?= rupiah($row['price']) ?></td>
            <td><span class="status-pill <?= $row['active'] ? 'completed' : 'cancelled' ?>"><?= $row['active'] ? 'Tersedia' : 'Habis' ?></span></td>
          <?php else: ?><td><?= $row['item_count'] ?></td><?php endif ?>
          <td><div class="row-actions">
            <a href="<?= site_url("admin/$type/" . $row['id'] . '/edit') ?>">Edit</a>
            <form method="post" action="<?= site_url("admin/$type/hapus/" . $row['id']) ?>" data-confirm="Hapus <?= esc($row['name'], 'attr') ?>?"><?= csrf_field() ?><button class="btn btn-text danger" type="submit">Hapus</button></form>
          </div></td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table></div>
  <?= view('food/pager') ?>
</div>
