<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function rupiah($jumlah)
{
    return 'Rp'.number_format($jumlah, 0, ',', '.');
}

function gambar_barang($nama)
{
    if ($nama === '') {
        return '';
    }
    $folder = is_file(FCPATH.'assets/'.basename($nama)) ? 'assets/' : 'assets/produk/';
    return base_url($folder.rawurlencode(basename($nama)));
}
