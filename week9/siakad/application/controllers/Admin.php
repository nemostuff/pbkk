<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $id = $this->session->userdata('admin_id');
        if (!$id) {
            redirect('kampus/login');
        }
        if (!$this->akademik->cari('users', ['id' => $id, 'level' => 'admin', 'blokir' => 'N'])) {
            $this->session->unset_userdata('admin_id');
            redirect('kampus/login');
        }
    }

    public function index()
    {
        $jumlah = [];
        foreach (['mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen', 'mata_kuliah' => 'Mata Kuliah', 'prodi' => 'Program Studi'] as $key => $label) {
            $jumlah[$key] = [$label, $this->db->count_all($key)];
        }
        $this->tampil('dashboard', 'Dashboard Administrator', ['jumlah' => $jumlah]);
    }

    public function data($tabel, $aksi = 'daftar', $id = null)
    {
        $modul = $this->config->item('modul');
        if (!isset($modul[$tabel]) || !in_array($aksi, ['daftar', 'tambah', 'detail', 'ubah', 'hapus'], true)) {
            show_404();
        }
        [$judul, $fields] = $modul[$tabel];
        $tunggal = !empty($modul[$tabel][2]);
        if ($tunggal) {
            if ($aksi !== 'daftar' && $aksi !== 'ubah') {
                show_404();
            }
            $aksi = 'ubah';
            $id = 1;
        }
        $tujuan = 'admin/data/'.$tabel;
        $row = $id === null ? [] : $this->akademik->cari($tabel, ['id' => $id]);
        if (!$tunggal && in_array($aksi, ['detail','ubah','hapus'], true) && !$row) {
            show_404();
        }
        if ($aksi === 'hapus') {
            $this->wajib_post();
            $boleh = $tabel !== 'users' || $id != $this->session->userdata('admin_id');
            $ok = $boleh && $this->akademik->hapus($tabel, $id);
            if ($ok && $tabel === 'mahasiswa') {
                $this->hapus_foto($row['foto']);
            }
            $this->selesai($tujuan, $ok ? 'Data dihapus.' : 'Data tidak dapat dihapus. Periksa relasi atau akun aktif.', !$ok);
        }
        $options = [];
        foreach ($fields as $field => $def) {
            if (($def[2] ?? '') === 'relation') {
                $options[$field] = array_column($this->akademik->semua($def[3]), $def[4], 'id');
            } elseif (($def[2] ?? '') === 'select') {
                $options[$field] = array_combine($def[3], $def[3]);
            }
        }
        $error = '';
        if ($this->kirim() && in_array($aksi, ['tambah','ubah'], true)) {
            if ($aksi === 'tambah' && $id !== null) {
                show_404();
            }
            $error = $this->simpan_data($tabel, $fields, $options, $row ?: [], $tunggal, $tujuan);
        }
        $this->tampil('data', $judul, compact('tabel', 'aksi', 'row', 'fields', 'options', 'tujuan', 'error') + [
            'rows' => $aksi === 'daftar' ? $this->akademik->semua($tabel) : [],
        ]);
    }

    public function tanggal_valid($nilai)
    {
        $tanggal = DateTime::createFromFormat('!Y-m-d', $nilai);
        $this->form_validation->set_message('tanggal_valid', 'Tanggal tidak valid.');
        return $tanggal && $tanggal->format('Y-m-d') === $nilai;
    }

    private function simpan_data($tabel, $fields, $options, $row, $tunggal, $tujuan)
    {
        $data = [];
        foreach ($fields as $field => $def) {
            [$label, $rules] = $def;
            $type = $def[2] ?? 'text';
            if ($type === 'file') {
                continue;
            }
            if ($type === 'password' && !$row) {
                $rules = 'required|'.$rules;
            }
            $this->form_validation->set_rules($field, $label, ($type === 'password' ? '' : 'trim|').$rules);
        }
        if (!$this->form_validation->run()) {
            return '';
        }
        foreach ($fields as $field => $def) {
            $type = $def[2] ?? 'text';
            $value = $this->input->post($field);
            if ($type === 'file') {
                continue;
            }
            if ($type === 'password') {
                if ($value !== null && $value !== '') {
                    $data[$field] = password_hash($value, PASSWORD_DEFAULT);
                }
                continue;
            }
            $data[$field] = trim($value);
            if (isset($options[$field]) && !array_key_exists($data[$field], $options[$field])) {
                return $def[0].' tidak valid.';
            }
        }
        if ($tabel === 'tahun_akademik') {
            [$awal, $akhir] = array_map('intval', explode('/', $data['tahun']));
            if ($akhir !== $awal + 1) {
                return 'Tahun akhir harus satu tahun setelah tahun awal.';
            }
        }
        if ($tabel === 'users' && ($row['id'] ?? null) == $this->session->userdata('admin_id')
            && ($data['level'] !== 'admin' || $data['blokir'] !== 'N')) {
            return 'Level atau status blokir akun yang sedang dipakai tidak dapat diubah.';
        }
        if ($tabel === 'mahasiswa' && !empty($_FILES['foto']['name'])) {
            $path = FCPATH.'assets/foto';
            if (!is_dir($path) && !mkdir($path, 0755, true) && !is_dir($path)) {
                return 'Folder foto tidak tersedia.';
            }
            $this->load->library('upload', [
                'upload_path' => $path, 'allowed_types' => 'jpg|jpeg|png',
                'max_size' => 2048, 'encrypt_name' => true, 'file_ext_tolower' => true,
            ]);
            if (!$this->upload->do_upload('foto')) {
                return strip_tags($this->upload->display_errors());
            }
            $data['foto'] = $this->upload->data('file_name');
        }
        if ($tunggal && !$row) {
            $data['id'] = 1;
        }
        if (!$this->akademik->simpan($tabel, $data, $row['id'] ?? null)) {
            $this->hapus_foto($data['foto'] ?? '');
            return 'Data tidak tersimpan. Periksa kode unik dan relasi.';
        }
        if (isset($data['foto'], $row['foto'])) {
            $this->hapus_foto($row['foto']);
        }
        $this->selesai($tujuan, 'Data disimpan.');
    }

    private function hapus_foto($nama)
    {
        if ($nama && is_file(FCPATH.'assets/foto/'.basename($nama))) {
            unlink(FCPATH.'assets/foto/'.basename($nama));
        }
    }

    public function studi($mode = 'krs')
    {
        $judul = ['krs' => 'Kartu Rencana Studi', 'khs' => 'Kartu Hasil Studi',
            'nilai' => 'Input Nilai', 'transkrip' => 'Transkrip Nilai'];
        if (!isset($judul[$mode])) {
            show_404();
        }
        $nim = trim((string) $this->input->get('nim'));
        $tahun = $this->input->get('tahun');
        $kuliah = $this->input->get('kuliah');
        $mahasiswa = $nim === '' ? null : $this->akademik->cari('mahasiswa', ['nim' => $nim]);
        $periode = ctype_digit((string) $tahun) ? $this->akademik->cari('tahun_akademik', ['id' => $tahun]) : null;
        $mk = ctype_digit((string) $kuliah) ? $this->akademik->cari('mata_kuliah', ['id' => $kuliah]) : null;
        $siap = $mode === 'nilai' ? $periode && $mk : $mahasiswa && ($mode === 'transkrip' || $periode);
        $tujuan = 'admin/studi/'.$mode;
        $url = $tujuan.'?'.http_build_query(['nim' => $nim, 'tahun' => $tahun, 'kuliah' => $kuliah]);
        $rows = $siap ? $this->akademik->studi($mahasiswa['id'] ?? null,
            $mode === 'transkrip' ? null : $periode['id'], $mode === 'nilai' ? $mk['id'] : null) : [];
        if ($this->kirim()) {
            if (!$siap || !in_array($mode, ['krs', 'nilai'], true)) {
                show_error('Pilihan studi tidak valid.', 400);
            }
            $this->simpan_studi($mode, $rows, $mahasiswa, $periode, $url);
        }
        $this->tampil('studi', $judul[$mode], compact('mode', 'tujuan', 'url', 'nim', 'tahun', 'kuliah',
            'mahasiswa', 'periode', 'mk', 'siap', 'rows') + [
            'periode_list' => $this->akademik->semua('tahun_akademik'),
            'kuliah_list' => $this->akademik->semua('mata_kuliah'),
        ]);
    }

    private function simpan_studi($mode, $rows, $mahasiswa, $periode, $url)
    {
        $id = $this->input->post('id');
        $entries = array_column($rows, null, 'id');
        if ($mode === 'nilai') {
            $nilai = $this->input->post('nilai');
            if (!is_array($nilai) || array_diff_key($nilai, $entries)) {
                $this->selesai($url, 'Entri nilai tidak valid.', true);
            }
            foreach ($nilai as $huruf) {
                if (!in_array($huruf, ['', 'A', 'B', 'C', 'D', 'E'], true)) {
                    $this->selesai($url, 'Nilai harus A, B, C, D, E, atau kosong.', true);
                }
            }
            $this->db->trans_start();
            foreach ($nilai as $entry => $huruf) {
                $this->db->where('mata_kuliah_id', $entries[$entry]['mata_kuliah_id']);
                $this->akademik->simpan('krs', ['nilai' => $huruf === '' ? null : $huruf], $entry);
            }
            $ok = $this->db->trans_complete();
        } elseif ($this->input->post('aksi') === 'hapus') {
            $ok = isset($entries[$id]) && $this->akademik->hapus('krs', $id);
        } else {
            $mk = $this->input->post('mata_kuliah_id');
            $mataKuliah = ctype_digit((string) $mk) ? $this->akademik->cari('mata_kuliah', ['id' => $mk]) : null;
            $valid = $mataKuliah && $mataKuliah['prodi_id'] === $mahasiswa['prodi_id'];
            $ok = false;
            if ($valid && ($id === '' || isset($entries[$id]))) {
                $data = ['mahasiswa_id' => $mahasiswa['id'], 'tahun_id' => $periode['id'], 'mata_kuliah_id' => $mk];
                if ($id !== '' && $entries[$id]['mata_kuliah_id'] != $mk) {
                    $data['nilai'] = null;
                }
                $ok = $this->akademik->simpan('krs', $data, $id === '' ? null : $id);
            }
        }
        $this->selesai($url, $ok ? 'Perubahan disimpan.' : 'Perubahan gagal. Periksa pilihan dan duplikasi mata kuliah.', !$ok);
    }

    public function pesan($id = null)
    {
        $row = $id === null ? null : $this->akademik->cari('pesan', ['id' => $id]);
        if ($id !== null && !$row) {
            show_404();
        }
        $error = '';
        $this->form_validation->set_rules('balasan', 'Balasan', 'trim|required|max_length[8000]');
        if ($this->kirim() && $row && !$row['dibalas'] && $this->form_validation->run()) {
            $alamat = getenv('SIAKAD_SMTP_USER');
            $sandi = getenv('SIAKAD_SMTP_PASSWORD');
            if (!$alamat || !$sandi) {
                $error = 'SMTP belum dikonfigurasi. Balasan tidak dikirim.';
            } else {
                $balasan = trim($this->input->post('balasan'));
                $this->load->library('email', [
                    'protocol' => 'smtp', 'smtp_host' => getenv('SIAKAD_SMTP_HOST') ?: 'smtp.gmail.com',
                    'smtp_port' => (int) (getenv('SIAKAD_SMTP_PORT') ?: 587),
                    'smtp_crypto' => getenv('SIAKAD_SMTP_CRYPTO') ?: 'tls',
                    'smtp_user' => $alamat, 'smtp_pass' => $sandi,
                    'newline' => "\r\n", 'crlf' => "\r\n",
                ]);
                $this->email->from($alamat, 'SIAKAD')->to($row['email'])
                    ->subject('Re: '.str_replace(["\r", "\n"], '', $row['subjek']))->message($balasan);
                if ($this->email->send()) {
                    $ok = $this->akademik->simpan('pesan', ['balasan' => $balasan, 'dibalas' => date('Y-m-d H:i:s')], $id);
                    $this->selesai('admin/pesan/'.$id, $ok ? 'Balasan dikirim.' : 'Balasan dikirim tetapi status gagal disimpan.', !$ok);
                }
                $error = 'Server SMTP tidak menerima balasan.';
            }
        }
        $this->tampil('pesan', 'Pesan Masuk', ['row' => $row, 'rows' => $this->akademik->semua('pesan'), 'error' => $error]);
    }
}
