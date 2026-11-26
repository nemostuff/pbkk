<section class="sheet">
<?php if (!$rows): ?><p>Belum ada invoice penjualan.</p><?php else: ?>
    <div class="table-responsive" tabindex="0" aria-label="Daftar invoice">
        <table class="table">
            <thead><tr><th scope="col">Invoice</th><th scope="col">Penerima</th><th scope="col">Tanggal</th><th scope="col">Total</th><th scope="col">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $item): ?>
                <tr>
                    <td>INV-<?= str_pad($item['id'], 5, '0', STR_PAD_LEFT) ?></td>
                    <td><?= html_escape($item['penerima']) ?></td>
                    <td><?= html_escape($item['dibuat']) ?></td>
                    <td><?= rupiah($item['total']) ?></td>
                    <td><a class="btn btn-outline-primary" href="<?= site_url('admin/invoice/'.$item['id']) ?>">Detail Invoice</a></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
</section>
