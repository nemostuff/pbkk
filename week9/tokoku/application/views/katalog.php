<?php if ($banner): ?>
    <figure class="banner" id="banner">
        <img src="<?= base_url('assets/slider'.$banner.'.jpg') ?>" alt="Ilustrasi toko dan belanja daring dari materi tutorial">
        <nav class="actions mt-2" aria-label="Banner katalog">
            <a class="btn btn-outline-primary" href="<?= site_url('toko').'?banner='.($banner === 1 ? '2' : '1').'#banner' ?>">
                <?= $banner === 1 ? 'Ilustrasi berikutnya' : 'Ilustrasi sebelumnya' ?>
            </a>
        </nav>
    </figure>
<?php endif ?>
<?php if (!$barang): ?><p class="sheet">Belum ada produk dalam kategori ini.</p><?php endif ?>
<div class="cards">
<?php foreach ($barang as $row): ?>
    <article class="sheet product-card">
        <?php $this->load->view('gambar_barang', ['row' => $row]); ?>
        <h2><?= html_escape($row['nama']) ?></h2>
        <p><?= html_escape($row['kategori']) ?> · <?= $row['stok'] ? 'Stok '.(int) $row['stok'] : 'Stok habis' ?></p>
        <p class="price"><?= rupiah($row['harga']) ?></p>
        <?php $this->load->view('aksi_produk', ['row' => $row, 'detail' => false]); ?>
    </article>
<?php endforeach ?>
</div>
