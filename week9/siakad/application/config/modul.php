<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$kode = ['Kode', 'required|max_length[20]'];
$nama = ['Nama', 'required|max_length[160]'];
$email = ['Email', 'required|valid_email|max_length[160]', 'email'];
$isi = ['Isi', 'required|max_length[8000]', 'textarea'];
$config['modul'] = [
    'jurusan' => ['Jurusan', ['kode' => $kode, 'nama' => $nama]],
    'prodi' => ['Program Studi', [
        'kode' => $kode, 'nama' => $nama,
        'jenjang' => ['Jenjang', 'required|in_list[D3,D4,S1,S2,S3]', 'select', ['D3','D4','S1','S2','S3']],
        'jurusan_id' => ['Jurusan', 'required|is_natural_no_zero', 'relation', 'jurusan', 'nama'],
    ]],
    'mata_kuliah' => ['Mata Kuliah', [
        'kode' => $kode, 'nama' => $nama,
        'sks' => ['SKS', 'required|is_natural_no_zero|less_than_equal_to[24]', 'number'],
        'semester' => ['Semester', 'required|is_natural_no_zero|less_than_equal_to[14]', 'number'],
        'prodi_id' => ['Program Studi', 'required|is_natural_no_zero', 'relation', 'prodi', 'nama'],
        'dosen_id' => ['Dosen', 'required|is_natural_no_zero', 'relation', 'dosen', 'nama'],
    ]],
    'mahasiswa' => ['Mahasiswa', [
        'nim' => ['NIM', 'required|max_length[20]'], 'nama' => $nama,
        'prodi_id' => ['Program Studi', 'required|is_natural_no_zero', 'relation', 'prodi', 'nama'],
        'alamat' => ['Alamat', 'required|max_length[255]'], 'email' => $email,
        'foto' => ['Foto', '', 'file'],
    ]],
    'tahun_akademik' => ['Tahun Akademik', [
        'tahun' => ['Tahun', 'required|regex_match[/^[0-9]{4}\/[0-9]{4}$/]'],
        'semester' => ['Semester', 'required|in_list[Ganjil,Genap]', 'select', ['Ganjil','Genap']],
        'status' => ['Status', 'required|in_list[Aktif,Nonaktif]', 'select', ['Aktif','Nonaktif']],
    ]],
    'dosen' => ['Dosen', ['nidn' => ['NIDN', 'required|max_length[20]'], 'nama' => $nama, 'email' => $email]],
    'users' => ['Users', [
        'username' => ['Username', 'required|alpha_dash|max_length[80]'], 'nama' => $nama,
        'email' => $email,
        'level' => ['Level', 'required|in_list[admin,user]', 'select', ['admin','user']],
        'blokir' => ['Blokir', 'required|in_list[N,Y]', 'select', ['N','Y']],
        'password' => ['Kata sandi', 'min_length[8]|max_length[72]', 'password'],
    ]],
    'identitas' => ['Identitas Website', [
        'nama' => $nama, 'alamat' => ['Alamat', 'required|max_length[255]'], 'email' => $email,
    ], true],
    'tentang' => ['Tentang Kampus', ['judul' => ['Judul', 'required|max_length[160]'], 'isi' => $isi], true],
    'informasi' => ['Informasi Kampus', [
        'judul' => ['Judul', 'required|max_length[160]'],
        'tanggal' => ['Tanggal', 'required|callback_tanggal_valid', 'date'],
        'isi' => $isi,
    ]],
];
