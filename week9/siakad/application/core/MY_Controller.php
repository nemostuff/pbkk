<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Akademik', 'akademik');
        $this->load->helper(['url', 'form']);
        $this->load->library(['session', 'form_validation']);
        $this->config->load('modul');
    }

    protected function tampil($halaman, $judul, $data = [])
    {
        $this->load->view('layout', $data + [
            'halaman' => $halaman,
            'judul' => $judul,
            'modul' => $this->config->item('modul'),
            'kampus' => $this->akademik->cari('identitas', ['id' => 1]),
        ]);
    }

    protected function kirim()
    {
        return $this->input->method() === 'post';
    }

    protected function wajib_post()
    {
        if (!$this->kirim()) {
            show_error('Metode tidak diizinkan.', 405);
        }
    }

    protected function selesai($tujuan, $pesan, $gagal = false)
    {
        $this->session->set_flashdata($gagal ? 'gagal' : 'berhasil', $pesan);
        redirect($tujuan);
    }
}
