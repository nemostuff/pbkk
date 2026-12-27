<dl class="price-list">
    <div><dt>Subtotal</dt><dd><?= esc(rupiah($subtotal)) ?></dd></div>
    <div><dt>Biaya admin</dt><dd><?= esc(rupiah($fee)) ?></dd></div>
    <div><dt>Diskon</dt><dd><?= esc(rupiah($discount ?? 0)) ?></dd></div>
    <div><dt>Total pembayaran</dt><dd><?= esc(rupiah($total)) ?></dd></div>
</dl>
