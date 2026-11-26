<section class="shop-section management-form" aria-labelledby="gallery-title">
    <h2 id="gallery-title">Galeri Produk</h2>
    <?php if ($images === []): ?>
        <p class="notice">Belum ada gambar. Pilih file pada formulir di atas untuk menambahkannya.</p>
    <?php else: ?>
        <div class="management-gallery">
        <?php foreach ($images as $index => $image): ?>
            <?php $path = 'admin/products/' . $product['id_product'] . '/images/' . $image['id_image']; ?>
            <figure class="management-image">
                <img src="<?= esc(product_image_url($image['image']), 'attr') ?>" alt="<?= esc($product['name'] . ', gambar ' . ($index + 1), 'attr') ?>">
                <figcaption class="d-grid gap-2">
                    <?php if ((int) $image['is_primary'] === 1): ?>
                        <span class="notice">Gambar Utama</span>
                    <?php else: ?>
                        <form method="post" action="<?= esc(site_url($path . '/primary'), 'attr') ?>">
                            <?= csrf_field() ?>
                            <button type="submit" class="button button-outline">Jadikan Utama</button>
                        </form>
                    <?php endif ?>
                    <?= view('partials/delete_form', [
                        'action' => $path . '/delete',
                        'confirmation' => 'Hapus gambar ini?',
                        'label' => 'Hapus gambar ' . ($index + 1),
                    ], ['saveData' => false]) ?>
                </figcaption>
            </figure>
        <?php endforeach ?>
        </div>
    <?php endif ?>
</section>
