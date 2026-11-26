<?php

function rupiah(int|float|string $amount): string
{
    $value = (float) $amount;

    return 'Rp' . number_format($value, floor($value) === $value ? 0 : 2, ',', '.');
}

function product_image_url(?string $image): string
{
    $path = 'assets/vendor/bag.svg';
    if ($image !== null && preg_match('~\Ademo/(banners/)?([a-z]+\.jpg)\z~', $image, $parts)) {
        $path = 'assets/images/' . ($parts[1] ?: 'products/') . $parts[2];
    } elseif ($image !== null && \App\Libraries\ProductUploads::isUploadName($image)) {
        $path = 'uploads/products/' . $image;
    }

    return base_url(is_file(FCPATH . $path) ? $path : 'assets/vendor/bag.svg');
}

function stock_label(int $stock): string
{
    return match (true) {
        $stock === 0 => 'Stok Habis',
        $stock <= config(\Config\Catalog::class)->lowStock => 'Stok Rendah',
        default => 'Stok Normal',
    };
}

function catalog_old(string $field, string|int|null $default = ''): string
{
    $value = old($field, $default, false);
    return is_scalar($value) ? (string) $value : '';
}

function catalog_slug(\CodeIgniter\Model $model, string $name, string $fallback, int $length): string
{
    $base = rtrim(substr(preg_replace('/[^a-z0-9-]/', '', mb_url_title($name, '-', true)), 0, $length - 17), '-');
    $base = $base ?: $fallback;
    $slug = $base;
    while ($model->where('slug', $slug)->first()) {
        $slug = $base . '-' . bin2hex(random_bytes(8));
    }

    return $slug;
}

function catalog_id(string $value): int
{
    $id = filter_var(ltrim($value, '0'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
    if ($id === false) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    return $id;
}

function shop_icon(string $name): string
{
    $url = esc(base_url('assets/vendor/' . $name . '.svg'), 'attr');

    return '<img class="shop-icon" src="' . $url . '" width="20" height="20" alt="" aria-hidden="true">';
}
