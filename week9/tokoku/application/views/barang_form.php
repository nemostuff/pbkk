<section class="sheet form-sheet">
    <?= form_open_multipart('admin/barang/'.$aksi.($row ? '/'.$row['id'] : '')) ?>
    <div class="form-group">
        <label for="nama">Nama produk</label>
        <input class="form-control" name="nama" id="nama" required maxlength="120" value="<?= set_value('nama', $row['nama'] ?? '') ?>">
    </div>
    <div class="form-group">
        <label for="keterangan">Keterangan</label>
        <textarea class="form-control" id="keterangan" name="keterangan" required maxlength="4000" rows="4"><?= set_value('keterangan', $row['keterangan'] ?? '') ?></textarea>
    </div>
    <div class="form-group">
        <label for="kategori_id">Kategori</label>
        <select class="form-control" id="kategori_id" name="kategori_id" required>
            <option value="">Pilih kategori</option>
            <?php foreach ($kategori as $item): ?>
                <option value="<?= $item['id'] ?>" <?= (string) $item['id'] === (string) set_value('kategori_id', $row['kategori_id'] ?? '') ? 'selected' : '' ?>>
                    <?= html_escape($item['nama']) ?>
                </option>
            <?php endforeach ?>
        </select>
    </div>
    <?php foreach (['harga'=>['Harga (rupiah)',1,1000000000], 'stok'=>['Stok',0,1000000]] as $key => [$label,$min,$max]): ?>
        <div class="form-group">
            <label for="<?= $key ?>"><?= $label ?></label>
            <input class="form-control" id="<?= $key ?>" name="<?= $key ?>" type="number" min="<?= $min ?>" max="<?= $max ?>" required value="<?= set_value($key, $row[$key] ?? '') ?>">
        </div>
    <?php endforeach ?>
    <div class="form-group">
        <label for="gambar">Gambar produk</label>
        <input class="form-control" id="gambar" name="gambar" type="file" accept="image/jpeg,image/png">
        <small>JPG atau PNG, maksimal 2 MB.</small>
    </div>
    <div class="actions">
        <button class="btn btn-primary">Simpan Produk</button>
        <a class="btn btn-outline-primary" href="<?= site_url('admin/barang') ?>">Kembali</a>
    </div>
    <?= form_close() ?>
    <?php if ($row): ?>
        <?= form_open('admin/barang/hapus/'.$row['id'], ['class' => 'mt-3']) ?>
        <button class="btn btn-outline-danger">Hapus Produk</button>
        <?= form_close() ?>
    <?php endif ?>
</section>
