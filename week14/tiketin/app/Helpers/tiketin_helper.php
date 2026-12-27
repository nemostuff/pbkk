<?php

function rupiah(int|string|null $value): string
{
    return 'Rp' . number_format((int) $value, 0, ',', '.');
}

function tanggal(string $value, bool $time = false): string
{
    $formatter = new IntlDateFormatter('id_ID', IntlDateFormatter::NONE, IntlDateFormatter::NONE, 'Asia/Jakarta');
    $formatter->setPattern($time ? 'd MMM y, HH:mm' : 'EEE, d MMM y');
    return $formatter->format(strtotime($value)) ?: $value;
}

function poster(?string $path): string
{
    return base_url($path ?: 'assets/images/poster-0.svg');
}

function status_label(string $status): string
{
    return [
        'Pending' => 'Menunggu pembayaran', 'Paid' => 'Lunas', 'Expired' => 'Kedaluwarsa',
        'Cancelled' => 'Dibatalkan', 'Refunded' => 'Dana dikembalikan', 'Failed' => 'Gagal',
        'Valid' => 'Valid', 'Used' => 'Sudah digunakan', 'Success' => 'Hadir',
        'active' => 'Aktif', 'inactive' => 'Nonaktif', 'published' => 'Terbit',
        'draft' => 'Draf', 'archived' => 'Arsip',
    ][$status] ?? $status;
}
