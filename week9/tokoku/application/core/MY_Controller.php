<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    protected $akun;

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Etalase', 'etalase');
        $this->load->helper(['url', 'form', 'toko']);
        $this->load->library(['session', 'form_validation']);
        $id = $this->session->userdata('user_id');
        $this->akun = $id ? $this->etalase->akun(['id' => $id]) : null;
    }

    protected function tampil($view, $judul, $data = [])
    {
        $this->load->view('layout', $data + [
            'view' => $view, 'judul' => $judul, 'akun' => $this->akun, 'kategori' => $this->etalase->kategori(),
            'jumlah_cart' => array_sum($this->cart()),
        ]);
    }

    protected function cart()
    {
        return $this->session->userdata('keranjang') ?: [];
    }

    protected function post()
    {
        return $this->input->method() === 'post';
    }

    protected function wajib_post()
    {
        if (!$this->post()) show_error('Metode tidak diizinkan.', 405);
    }

    protected function selesai($tujuan, $text, $gagal = false)
    {
        $this->session->set_flashdata($gagal ? 'gagal' : 'berhasil', $text);
        redirect($tujuan);
    }
}
