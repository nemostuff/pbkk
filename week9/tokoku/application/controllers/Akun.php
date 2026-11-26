<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akun extends MY_Controller
{
    public function login()
    {
        if ($this->akun) redirect('toko');
        $error = '';
        $this->form_validation->set_rules('username', 'Username', 'trim|required|max_length[60]');
        $this->form_validation->set_rules('password', 'Kata sandi', 'required|max_length[72]');
        if ($this->post() && $this->form_validation->run()) {
            $akun = $this->etalase->akun(['username' => trim($this->input->post('username'))]);
            if ($akun && password_verify($this->input->post('password'), $akun['password'])) {
                $this->session->sess_regenerate(true);
                $this->session->set_userdata('user_id', $akun['id']);
                $next = $this->session->userdata('lanjut_checkout');
                $this->session->unset_userdata('lanjut_checkout');
                redirect($akun['role'] === 'admin' ? 'admin' : ($next ? 'toko/pembayaran' : 'toko'));
            }
            $error = 'Username atau kata sandi salah.';
        }
        $this->tampil('akun', 'Masuk', ['daftar' => false, 'error' => $error]);
    }

    public function daftar()
    {
        if ($this->akun) redirect('toko');
        $error = '';
        $this->form_validation->set_rules('nama', 'Nama', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('username', 'Username', 'trim|required|alpha_dash|min_length[3]|max_length[60]');
        $this->form_validation->set_rules('password', 'Kata sandi', 'required|min_length[8]|max_length[72]');
        $this->form_validation->set_rules('konfirmasi', 'Konfirmasi kata sandi', 'required|matches[password]');
        if ($this->post() && $this->form_validation->run()) {
            $ok = $this->db->insert('users', [
                'nama' => trim($this->input->post('nama')), 'username' => trim($this->input->post('username')),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT), 'role' => 'pembeli',
            ]);
            if ($ok) $this->selesai('akun/login', 'Akun dibuat. Silakan masuk.');
            $error = 'Akun tidak tersimpan. Coba username lain.';
        }
        $this->tampil('akun', 'Daftar Akun', ['daftar' => true, 'error' => $error]);
    }

    public function keluar()
    {
        $this->wajib_post();
        $this->session->sess_destroy();
        redirect('toko');
    }
}
