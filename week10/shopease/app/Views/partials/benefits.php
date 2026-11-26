<?php
$benefits = [
    ['bag', 'Belanja Mudah', 'Cari produk, bandingkan harga, dan lihat stok langsung di katalog.'],
    ['shield-check', 'Pembayaran Aman', 'Pembayaran direncanakan untuk tahap pengembangan berikutnya.'],
    ['truck', 'Pengiriman Praktis', 'Pilihan kurir dan pelacakan belum tersedia pada versi demo.'],
    ['chat-dots', 'Dukungan Pelanggan', 'Halaman Kontak menampilkan contoh kanal bantuan dan formulir.'],
];
?>
<section class="benefits" aria-labelledby="benefits-title">
    <div class="store-container">
        <div class="section-head">
            <div>
                <p class="eyebrow">Pengalaman ShopEase</p>
                <h2 id="benefits-title">Belanja dengan lebih terarah</h2>
            </div>
        </div>
        <div class="benefit-grid">
            <?php foreach ($benefits as [$icon, $name, $description]): ?>
                <div class="benefit">
                    <span class="tile-icon"><?= shop_icon($icon) ?></span>
                    <div>
                        <h3><?= esc($name) ?></h3>
                        <p><?= esc($description) ?></p>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>
