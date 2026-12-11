<div class="container page-space">
  <h1>Pengguna</h1>
  <div class="surface p-0 table-responsive data-table"><table class="table align-middle mb-0">
    <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Terdaftar</th><th>Aksi</th></tr></thead>
    <tbody><?php foreach ($users as $user): ?>
      <tr><th scope="row"><?= esc($user['name']) ?></th><td><?= esc($user['email']) ?></td><td><?= $user['role'] === 'admin' ? 'Admin' : 'Pelanggan' ?></td><td><?= tea_date($user['created_at']) ?></td><td><?php if ($user['role'] === 'customer'): ?><a href="<?= site_url('admin/pengguna/' . $user['id'] . '/edit') ?>">Edit profil</a><?php endif ?></td></tr>
    <?php endforeach ?></tbody>
  </table></div>
  <?= view('food/pager') ?>
</div>
