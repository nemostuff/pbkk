<?= $this->extend('layouts/portal') ?>
<?= $this->section('workspace') ?>
<?php if ($simulation): ?><p class="notice">Pembayaran simulasi lokal. Pilihan hasil mengirim notifikasi bertanda tangan ke layanan verifikasi.</p><?php endif ?>
<?php if (!$rows): ?><p class="empty">Belum ada <?= $payments ? 'pembayaran' : 'pesanan' ?> untuk event yang kamu kelola.</p><?php endif ?>
<?php if ($rows): ?>
<div class="table-responsive surface">
    <table class="table align-middle" data-datatable>
        <thead><tr><th>Event / Pesanan</th><th><?= $payments ? 'Referensi' : 'Pelanggan' ?></th><th>Nominal</th><th>Status</th><th>Tindakan</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <th scope="row"><?= esc($row['event_name']) ?><br><small><?= esc($row['booking_code']) ?></small></th>
                <td><?= esc($payments ? $row['payment_reference'] : $row['name']) ?></td>
                <td data-order="<?= (int) ($payments ? $row['amount'] : $row['total_amount']) ?>"><?= esc(rupiah($payments ? $row['amount'] : $row['total_amount'])) ?></td>
                <td><?= esc(status_label($payments ? $row['payment_status'] : $row['status'])) ?>
                    <?php if (!empty($row['reconciliation'])): ?><br><strong>Rekonsiliasi:</strong> <?= esc($row['reconciliation']) ?><?php endif ?>
                </td>
                <td>
                    <?php if ($payments && $simulation && in_array($row['payment_status'], ['Pending', 'Expired', 'Paid'], true)): ?>
                        <form class="form-stack" method="post" action="<?= site_url(session('role') . '/payments/' . $row['id'] . '/simulate') ?>">
                            <?= csrf_field() ?>
                            <label>Hasil simulasi<select class="form-select" name="result">
                                <?php if ($row['payment_status'] === 'Paid'): ?><option value="Refunded">Catat refund simulasi</option><?php endif ?>
                                <option value="Paid">Berhasil</option>
                                <?php if ($row['payment_status'] === 'Pending'): ?><option value="Failed">Gagal</option><option value="Expired">Kedaluwarsa</option><?php endif ?>
                            </select></label>
                            <button class="btn btn-outline-primary">Kirim callback</button>
                        </form>
                    <?php elseif (!$payments && $row['status'] === 'Pending'): ?>
                        <form method="post" action="<?= site_url(session('role') . '/bookings/' . $row['id'] . '/cancel') ?>" data-confirm="Batalkan pesanan dan lepas reservasi?">
                            <?= csrf_field() ?><button class="btn btn-outline-danger">Batalkan</button>
                        </form>
                    <?php else: ?>Tidak ada tindakan<?php endif ?>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?php endif ?>
<?= $this->endSection() ?>
