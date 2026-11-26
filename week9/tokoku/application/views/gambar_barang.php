<?php if ($row['gambar'] !== ''): ?>
    <img class="product-image" src="<?= gambar_barang($row['gambar']) ?>" alt="<?= html_escape($row['nama']) ?>">
<?php else: ?>
    <p class="product-image missing-image">Foto belum tersedia</p>
<?php endif ?>
