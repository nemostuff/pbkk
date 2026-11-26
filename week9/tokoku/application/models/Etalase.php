<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Etalase extends CI_Model
{
    public function kategori()
    {
        return $this->db->order_by('id')->get('kategori')->result_array();
    }

    public function daftar($kategori = null)
    {
        $this->db->select('barang.*, kategori.nama AS kategori')->join('kategori', 'kategori.id = barang.kategori_id');
        if ($kategori !== null) {
            $this->db->where('kategori_id', $kategori);
        }
        return $this->db->order_by('barang.id')->get('barang')->result_array();
    }

    public function barang($id)
    {
        return $this->db->select('barang.*, kategori.nama AS kategori')->join('kategori', 'kategori.id = barang.kategori_id')
            ->get_where('barang', ['barang.id' => $id])->row_array();
    }

    public function akun($kriteria)
    {
        return $this->db->get_where('users', $kriteria)->row_array();
    }

    public function daftar_keranjang($cart)
    {
        $rows = [];
        foreach ($cart as $id => $jumlah) {
            $row = $this->barang($id);
            $rows[$id] = ['id' => $id, 'jumlah' => $jumlah, 'barang' => $row,
                'subtotal' => $row ? (int) $row['harga'] * $jumlah : 0];
        }
        return $rows;
    }

    public function pesan($invoice, $rows)
    {
        ksort($rows, SORT_NUMERIC);
        $this->db->trans_begin();
        $ok = $this->db->insert('invoice', $invoice);
        $id = $this->db->insert_id();
        foreach ($rows as $key => $item) {
            if (!$ok || !$item['barang']) {
                $ok = false;
                break;
            }
            $jumlah = (int) $item['jumlah'];
            $query = $this->db->query('SELECT nama, harga, stok FROM barang WHERE id = ? FOR UPDATE', [$key]);
            $row = $query ? $query->row_array() : null;
            if (!$row || $row['stok'] < $jumlah || $row['harga'] !== $item['barang']['harga']) {
                $ok = false;
                break;
            }
            $ok = $this->db->where('id', $key)->set('stok', 'stok - '.$jumlah, false)->update('barang')
                && $this->db->insert('pesanan', ['invoice_id' => $id, 'nama' => $row['nama'],
                    'jumlah' => $jumlah, 'harga' => $row['harga']]);
        }
        if ($ok && $this->db->trans_status() && $this->db->trans_commit()) {
            return $id;
        }
        $this->db->trans_rollback();
        return null;
    }

    public function invoice($id = null)
    {
        $this->db->select('invoice.*, COALESCE(SUM(pesanan.harga * pesanan.jumlah), 0) AS total')
            ->join('pesanan', 'pesanan.invoice_id = invoice.id', 'left')->group_by('invoice.id');
        if ($id !== null) {
            return $this->db->where('invoice.id', $id)->get('invoice')->row_array();
        }
        return $this->db->order_by('invoice.id', 'DESC')->get('invoice')->result_array();
    }
}
