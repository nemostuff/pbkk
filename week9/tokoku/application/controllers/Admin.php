<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->akun) redirect('akun/login');
        if ($this->akun['role'] !== 'admin') show_error('Akses administrator diperlukan.', 403);
    }

    public function index()
    {
        $this->tampil('admin_home', 'Dashboard Administrator', [
            'total_barang' => $this->db->count_all('barang'),
            'total_invoice' => $this->db->count_all('invoice'),
        ]);
    }

    public function barang($aksi = 'daftar', $id = null)
    {
        if (!in_array($aksi, ['daftar', 'tambah', 'ubah', 'hapus'], true)) show_404();
        if ($aksi === 'daftar') {
            $this->tampil('barang_list', 'Data Produk', ['rows' => $this->etalase->daftar()]);
            return;
        }
        $row = $id === null ? null : $this->etalase->barang($id);
        if ($aksi === 'tambah' ? $id !== null : !$row) show_404();
        if ($aksi === 'hapus') {
            $this->wajib_post();
            $ok = $this->db->where('id', $id)->delete('barang');
            if ($ok) $this->hapus_foto($row['gambar']);
            $this->selesai('admin/barang', $ok ? 'Produk dihapus.' : 'Produk tidak dapat dihapus.', !$ok);
        }
        $this->form_validation->set_rules('nama', 'Nama produk', 'trim|required|max_length[120]');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|required|max_length[4000]');
        $this->form_validation->set_rules('kategori_id', 'Kategori', 'required|is_natural_no_zero');
        $this->form_validation->set_rules('harga', 'Harga', 'required|is_natural_no_zero|less_than_equal_to[1000000000]');
        $this->form_validation->set_rules('stok', 'Stok', 'required|is_natural|less_than_equal_to[1000000]');
        $error = '';
        if ($this->post() && $this->form_validation->run()) {
            $data = array_map('trim', $this->input->post(['nama', 'keterangan', 'kategori_id', 'harga', 'stok']));
            $error = $this->simpan_barang($data, $row);
        }
        $this->tampil('barang_form', $aksi === 'tambah' ? 'Tambah Produk' : 'Ubah Produk', compact('aksi', 'row', 'error'));
    }

    private function simpan_barang($data, $row)
    {
        if (!$this->db->get_where('kategori', ['id' => $data['kategori_id']])->row_array()) {
            return 'Kategori tidak ditemukan.';
        }
        if (!empty($_FILES['gambar']['name'])) {
            $folder = FCPATH.'assets/produk';
            if (!is_dir($folder) && !mkdir($folder, 0755, true) && !is_dir($folder)) {
                return 'Folder gambar tidak tersedia.';
            }
            $this->load->library('upload', [
                'upload_path' => $folder, 'allowed_types' => 'jpg|jpeg|png',
                'max_size' => 2048, 'encrypt_name' => true, 'file_ext_tolower' => true,
            ]);
            if (!$this->upload->do_upload('gambar')) return strip_tags($this->upload->display_errors());
            $data['gambar'] = $this->upload->data('file_name');
        }
        $ok = $row ? $this->db->where('id', $row['id'])->update('barang', $data) : $this->db->insert('barang', $data);
        if (!$ok) {
            $this->hapus_foto($data['gambar'] ?? '');
            return 'Produk gagal disimpan.';
        }
        if (isset($data['gambar'], $row['gambar'])) $this->hapus_foto($row['gambar']);
        $this->selesai('admin/barang', 'Produk disimpan.');
    }

    private function hapus_foto($nama)
    {
        $path = FCPATH.'assets/produk/'.basename($nama);
        if ($nama && is_file($path)) unlink($path);
    }

    public function invoice($id = null)
    {
        if ($id === null) {
            $this->tampil('invoice_list', 'Invoice Penjualan', ['rows' => $this->etalase->invoice()]);
            return;
        }
        $invoice = $this->etalase->invoice($id);
        if (!$invoice) show_404();
        $this->tampil('invoice_detail', 'Detail Invoice Penjualan', [
            'invoice' => $invoice, 'admin' => true,
            'items' => $this->db->get_where('pesanan', ['invoice_id' => $id])->result_array(),
        ]);
    }
}
