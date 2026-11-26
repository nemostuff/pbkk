<section class="sheet form-sheet">
    <p>Pesanan demo mencatat pilihan bank dan ekspedisi. Halaman ini tidak menarik dana.</p>
    <ul>
        <?php foreach ($rows as $item): ?>
            <li><?= html_escape($item['barang']['nama']) ?> × <?= $item['jumlah'] ?>: <?= rupiah($item['subtotal']) ?></li>
        <?php endforeach ?>
    </ul>
    <p class="price">Total <?= rupiah(array_sum(array_column($rows, 'subtotal'))) ?></p>
    <?= form_open('toko/pembayaran', [], ['ringkasan' => $snapshot]) ?>
    <?php foreach (['penerima' => ['Nama penerima','text',100], 'alamat' => ['Alamat','text',255], 'telepon' => ['Nomor telepon','tel',30]] as $key => [$label,$type,$len]): ?>
        <div class="form-group">
            <label for="<?= $key ?>"><?= $label ?></label>
            <input class="form-control" id="<?= $key ?>" name="<?= $key ?>" type="<?= $type ?>" required maxlength="<?= $len ?>" value="<?= set_value($key, $key === 'penerima' ? $akun['nama'] : '') ?>">
        </div>
    <?php endforeach ?>
    <?php foreach (['ekspedisi' => ['Ekspedisi',$ekspedisi], 'pembayaran' => ['Metode pembayaran',$pembayaran]] as $key => [$label,$list]): ?>
        <div class="form-group">
            <label for="<?= $key ?>"><?= $label ?></label>
            <select class="form-control" id="<?= $key ?>" name="<?= $key ?>" required>
                <option value="">Pilih <?= strtolower($label) ?></option>
                <?php foreach ($list as $value): ?>
                    <option <?= set_select($key, $value) ?>><?= html_escape($value) ?></option>
                <?php endforeach ?>
            </select>
        </div>
    <?php endforeach ?>
    <div class="actions">
        <button class="btn btn-primary">Buat Pesanan</button>
        <a class="btn btn-outline-primary" href="<?= site_url('toko/keranjang') ?>">Kembali ke Keranjang</a>
    </div>
    <?= form_close() ?>
</section>
