<div class="actions">
    <?php if ($row['stok'] > 0 && ($akun['role'] ?? '') !== 'admin'): ?>
        <?= form_open('toko/tambah/'.$row['id']) ?>
        <button class="btn btn-primary">Tambah ke Keranjang</button>
        <?= form_close() ?>
    <?php endif ?>
    <?php if ($detail): ?>
        <a class="btn btn-outline-primary" href="<?= site_url('toko/kategori/'.$row['kategori_id']) ?>">Lihat Kategori</a>
    <?php else: ?>
        <a class="btn btn-outline-primary" href="<?= site_url('toko/produk/'.$row['id']) ?>">Detail</a>
    <?php endif ?>
</div>
