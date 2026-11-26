<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Toko extends MY_Controller
{
    public function index()
    {
        $slide = $this->input->get('banner') === '2' ? 2 : 1;
        $this->tampil('katalog', 'Katalog Produk', ['barang' => $this->etalase->daftar(), 'banner' => $slide]);
    }

    public function kategori($id)
    {
        $row = $this->db->get_where('kategori', ['id' => $id])->row_array();
        if (!$row) show_404();
        $this->tampil('katalog', $row['nama'], ['barang' => $this->etalase->daftar($id), 'banner' => false]);
    }

    public function produk($id)
    {
        $row = $this->etalase->barang($id);
        if (!$row) show_404();
        $this->tampil('produk', $row['nama'], ['row' => $row]);
    }

    public function tambah($id)
    {
        $this->wajib_post();
        $row = $this->etalase->barang($id);
        if (!$row) show_404();
        $cart = $this->cart();
        $qty = ($cart[$id] ?? 0) + 1;
        if ($qty > $row['stok']) {
            $this->selesai('toko/keranjang', 'Stok tidak cukup.', true);
        }
        $cart[$id] = $qty;
        $this->session->set_userdata('keranjang', $cart);
        $this->selesai('toko/keranjang', 'Produk ditambahkan.');
    }

    public function keranjang()
    {
        $cart = $this->cart();
        if ($this->post()) {
            $aksi = $this->input->post('aksi');
            if ($aksi === 'kosongkan') {
                $this->session->unset_userdata('keranjang');
                $this->selesai('toko/keranjang', 'Keranjang dikosongkan.');
            }
            $id = $this->input->post('id');
            if (!is_scalar($id) || !array_key_exists($id, $cart)) show_404();
            if ($aksi === 'hapus') {
                unset($cart[$id]);
            } elseif ($aksi === 'ubah') {
                $row = $this->etalase->barang($id);
                $qty = $this->input->post('jumlah');
                if (!$row || !is_string($qty) || !ctype_digit($qty) || (int) $qty < 1 || (int) $qty > $row['stok']) {
                    $this->selesai('toko/keranjang', 'Jumlah harus sesuai dengan stok.', true);
                }
                $cart[$id] = (int) $qty;
            } else {
                show_error('Aksi tidak dikenal.', 400);
            }
            $this->session->set_userdata('keranjang', $cart);
            $this->selesai('toko/keranjang', $aksi === 'hapus' ? 'Produk dihapus.' : 'Jumlah diperbarui.');
        }
        $this->tampil('keranjang', 'Detail Keranjang Belanja', ['rows' => $this->etalase->daftar_keranjang($cart)]);
    }

    public function pembayaran()
    {
        if (!$this->akun) {
            $this->session->set_userdata('lanjut_checkout', true);
            $this->selesai('akun/login', 'Masuk untuk melanjutkan pembayaran.');
        }
        if ($this->akun['role'] !== 'pembeli') {
            show_error('Pembayaran tersedia untuk akun pembeli.', 403);
        }
        $rows = $this->etalase->daftar_keranjang($this->cart());
        if (!$rows) $this->selesai('toko/keranjang', 'Keranjang masih kosong.', true);
        foreach ($rows as $item) {
            if (!$item['barang'] || $item['jumlah'] > $item['barang']['stok']) {
                $this->selesai('toko/keranjang', 'Ada produk yang habis atau stoknya berubah. Periksa keranjang.', true);
            }
        }
        $ekspedisi = ['JNE', 'TIKI', 'Pos Indonesia'];
        $pembayaran = ['BCA', 'BNI', 'BRI', 'Mandiri'];
        $error = '';
        $this->form_validation->set_rules('penerima', 'Nama penerima', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('alamat', 'Alamat', 'trim|required|max_length[255]');
        $this->form_validation->set_rules('telepon', 'Nomor telepon', 'trim|required|max_length[30]|regex_match[/^[0-9+() -]+$/]');
        $this->form_validation->set_rules('ekspedisi', 'Ekspedisi', 'required|in_list['.implode(',', $ekspedisi).']');
        $this->form_validation->set_rules('pembayaran', 'Metode pembayaran', 'required|in_list['.implode(',', $pembayaran).']');
        $snapshot = hash('sha256', serialize($rows));
        if ($this->post() && $this->form_validation->run()) {
            if (!is_string($this->input->post('ringkasan')) || !hash_equals($snapshot, $this->input->post('ringkasan'))) {
                $error = 'Keranjang atau data produk berubah. Periksa total sebelum membuat pesanan.';
            } else {
                $fields = $this->input->post(['penerima', 'alamat', 'telepon', 'ekspedisi', 'pembayaran']);
                $id = $this->etalase->pesan(array_map('trim', $fields) + ['user_id' => $this->akun['id']], $rows);
                if ($id !== null) {
                    $this->session->unset_userdata('keranjang');
                    redirect('toko/pesanan/'.$id);
                }
                $error = 'Pesanan belum tersimpan. Silakan periksa kembali stok dan harga.';
            }
        }
        $this->tampil('pembayaran', 'Pembayaran', compact('rows', 'ekspedisi', 'pembayaran', 'error', 'snapshot'));
    }

    public function pesanan($id)
    {
        $invoice = $this->etalase->invoice($id);
        if (!$invoice || !$this->akun || $invoice['user_id'] !== $this->akun['id']) show_404();
        $this->tampil('invoice_detail', 'Pesanan Tercatat', [
            'invoice' => $invoice, 'admin' => false,
            'items' => $this->db->get_where('pesanan', ['invoice_id' => $id])->result_array(),
        ]);
    }
}
