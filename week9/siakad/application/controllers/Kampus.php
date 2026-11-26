<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kampus extends MY_Controller
{
    public function index()
    {
        $this->tampil('kampus', 'Beranda', [
            'tentang' => $this->akademik->cari('tentang', ['id' => 1]),
            'informasi' => $this->db->order_by('tanggal', 'DESC')->get('informasi')->result_array(),
        ]);
    }

    public function kontak()
    {
        $this->form_validation->set_rules('nama', 'Nama', 'trim|required|max_length[160]');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[160]');
        $this->form_validation->set_rules('subjek', 'Subjek', 'trim|required|max_length[160]');
        $this->form_validation->set_rules('isi', 'Pesan', 'trim|required|max_length[8000]');
        if ($this->kirim() && $this->form_validation->run()) {
            $data = $this->input->post(['nama', 'email', 'subjek', 'isi']);
            $ok = $this->akademik->simpan('pesan', array_map('trim', $data));
            $this->selesai('kampus/kontak', $ok ? 'Pesan diterima.' : 'Pesan belum tersimpan.', !$ok);
        }
        $this->tampil('kontak', 'Hubungi Kami');
    }

    public function login()
    {
        if ($this->session->userdata('admin_id')) {
            redirect('admin');
        }
        $this->form_validation->set_rules('username', 'Username', 'trim|required|max_length[80]');
        $this->form_validation->set_rules('password', 'Kata sandi', 'required|max_length[72]');
        $error = '';
        if ($this->kirim() && $this->form_validation->run()) {
            $user = $this->akademik->cari('users', [
                'username' => trim($this->input->post('username')), 'level' => 'admin', 'blokir' => 'N',
            ]);
            if ($user && password_verify($this->input->post('password'), $user['password'])) {
                $this->session->sess_regenerate(true);
                $this->session->set_userdata('admin_id', $user['id']);
                redirect('admin');
            }
            $error = 'Username atau kata sandi salah.';
        }
        $this->tampil('login', 'Masuk Administrator', ['error' => $error]);
    }

    public function logout()
    {
        $this->wajib_post();
        $this->session->sess_destroy();
        redirect('kampus/login');
    }
}
