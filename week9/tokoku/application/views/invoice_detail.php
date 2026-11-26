<section class="sheet">
    <h2>INV-<?= str_pad($invoice['id'], 5, '0', STR_PAD_LEFT) ?></h2>
    <p>Pesanan demo · Pembayaran belum diverifikasi</p>
    <dl class="order-meta">
        <?php foreach (['penerima'=>'Penerima','alamat'=>'Alamat','telepon'=>'Telepon','ekspedisi'=>'Ekspedisi',
            'pembayaran'=>'Metode pembayaran','dibuat'=>'Waktu pesanan'] as $key => $label): ?>
            <div><dt><?= $label ?></dt><dd><?= html_escape($invoice[$key]) ?></dd></div>
        <?php endforeach ?>
    </dl>
    <div class="table-responsive" tabindex="0" aria-label="Rincian pesanan">
        <table class="table">
            <thead><tr><th scope="col">Produk</th><th scope="col">Jumlah</th><th scope="col">Harga</th><th scope="col">Subtotal</th></tr></thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= html_escape($item['nama']) ?></td>
                    <td><?= (int) $item['jumlah'] ?></td>
                    <td><?= rupiah($item['harga']) ?></td>
                    <td><?= rupiah($item['harga'] * $item['jumlah']) ?></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <p class="price">Total <?= rupiah($invoice['total']) ?></p>
    <a class="btn btn-outline-primary no-print" href="<?= site_url($admin ? 'admin/invoice' : 'toko') ?>"><?= $admin ? 'Kembali ke Invoice' : 'Kembali ke Katalog' ?></a>
</section>
