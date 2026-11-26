<section class="sheet">
<?php if (!$rows): ?>
    <p>Keranjang masih kosong.</p>
    <a class="btn btn-primary" href="<?= site_url('toko') ?>">Lihat Katalog</a>
<?php else: ?>
    <?php $valid = true; ?>
    <div class="table-responsive" tabindex="0" aria-label="Isi keranjang">
        <table class="table">
            <thead><tr><th scope="col">Produk</th><th scope="col">Harga</th><th scope="col">Jumlah</th><th scope="col">Subtotal</th><th scope="col">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $item): ?>
                <?php $row = $item['barang']; $cukup = $row && $row['stok'] >= $item['jumlah']; $valid = $valid && $cukup; ?>
                <tr>
                    <td><?= html_escape($row['nama'] ?? 'Produk tidak tersedia') ?>
                        <?php if ($row && !$cukup): ?><small class="d-block text-danger">Stok tersisa: <?= (int) $row['stok'] ?></small><?php endif ?>
                    </td>
                    <td><?= $row ? rupiah($row['harga']) : 'Tidak tersedia' ?></td>
                    <td>
                        <?php if ($row && $row['stok']): ?>
                            <?= form_open('toko/keranjang', ['class' => 'actions'], ['id' => $item['id'], 'aksi' => 'ubah']) ?>
                            <input class="form-control qty" type="number" name="jumlah" value="<?= $item['jumlah'] ?>" min="1" max="<?= $row['stok'] ?>" aria-label="Jumlah <?= html_escape($row['nama']) ?>" required>
                            <button class="btn btn-outline-primary">Ubah</button>
                            <?= form_close() ?>
                        <?php else: ?>
                            <?= (int) $item['jumlah'] ?>
                        <?php endif ?>
                    </td>
                    <td><?= rupiah($item['subtotal']) ?></td>
                    <td><?= form_open('toko/keranjang', [], ['id' => $item['id'], 'aksi' => 'hapus']) ?>
                        <button class="btn btn-outline-danger">Hapus</button>
                        <?= form_close() ?>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <p class="price">Total <?= rupiah(array_sum(array_column($rows, 'subtotal'))) ?></p>
    <div class="actions">
        <?php if ($valid && ($akun['role'] ?? '') !== 'admin'): ?>
            <a class="btn btn-primary" href="<?= site_url('toko/pembayaran') ?>">Lanjut ke Pembayaran</a>
        <?php endif ?>
        <a class="btn btn-outline-primary" href="<?= site_url('toko') ?>">Lanjut Belanja</a>
        <?= form_open('toko/keranjang', [], ['aksi' => 'kosongkan']) ?>
        <button class="btn btn-outline-danger">Kosongkan Keranjang</button>
        <?= form_close() ?>
    </div>
<?php endif ?>
</section>
