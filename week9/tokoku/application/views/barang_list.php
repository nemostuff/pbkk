<section class="sheet">
    <a class="btn btn-primary mb-3" href="<?= site_url('admin/barang/tambah') ?>">Tambah Produk</a>
    <?php if (!$rows): ?>
        <p>Belum ada produk.</p>
    <?php else: ?>
        <div class="table-responsive" tabindex="0" aria-label="Daftar produk">
            <table class="table">
                <thead><tr><th scope="col">Produk</th><th scope="col">Kategori</th><th scope="col">Harga</th><th scope="col">Stok</th><th scope="col">Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= html_escape($row['nama']) ?></td>
                        <td><?= html_escape($row['kategori']) ?></td>
                        <td><?= rupiah($row['harga']) ?></td>
                        <td><?= (int) $row['stok'] ?></td>
                        <td><div class="actions">
                            <a class="btn btn-outline-primary" href="<?= site_url('toko/produk/'.$row['id']) ?>">Detail</a>
                            <a class="btn btn-outline-primary" href="<?= site_url('admin/barang/ubah/'.$row['id']) ?>">Ubah</a>
                        </div></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</section>
