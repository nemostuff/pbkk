<?php

function rupiah(int $amount): string
{
    return 'Rp' . number_format($amount, 0, ',', '.');
}

function shop_icon(string $name): string
{
    $url = esc(base_url('assets/vendor/' . $name . '.svg'), 'attr');

    return '<img class="shop-icon" src="' . $url . '" width="20" height="20" alt="" aria-hidden="true">';
}
