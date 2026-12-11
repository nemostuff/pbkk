<?php

use App\Libraries\Orders;

function rupiah(int|string $amount): string
{
    return 'Rp' . number_format((int) $amount, 0, ',', '.');
}

function order_code(int|string $id): string
{
    return 'HC-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT);
}

function status_label(string $status): string
{
    return Orders::LABELS[$status];
}

function tea_photo(array $row): string
{
    $photo = $row['image'] ?? '';
    if (str_starts_with($photo, 'upload/')) {
        return site_url('foto/' . rawurlencode(substr($photo, 7)));
    }
    return base_url('assets/images/' . ($photo ?: 'tea1.webp'));
}

function tea_date(?string $date): string
{
    return $date ? date('d/m/Y H:i', strtotime($date)) . ' WIB' : '—';
}
