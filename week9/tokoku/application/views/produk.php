<section class="sheet product-detail">
    <?php $this->load->view('gambar_barang', ['row' => $row]); ?>
    <div>
        <h2>Informasi Produk</h2>
        <p><?= nl2br(html_escape($row['keterangan'])) ?></p>
        <p>Kategori: <?= html_escape($row['kategori']) ?> · <?= $row['stok'] ? 'Stok '.(int) $row['stok'] : 'Stok habis' ?></p>
        <p class="price"><?= rupiah($row['harga']) ?></p>
        <?php $this->load->view('aksi_produk', ['row' => $row, 'detail' => true]); ?>
    </div>
</section>
