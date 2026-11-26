<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akademik extends CI_Model
{
    public function semua($tabel)
    {
        return $this->db->order_by('id', 'ASC')->get($tabel)->result_array();
    }

    public function cari($tabel, $kriteria)
    {
        return $this->db->get_where($tabel, $kriteria)->row_array();
    }

    public function simpan($tabel, $data, $id = null)
    {
        return $id === null
            ? $this->db->insert($tabel, $data)
            : $this->db->where('id', $id)->update($tabel, $data);
    }

    public function hapus($tabel, $id)
    {
        return $this->db->where('id', $id)->delete($tabel);
    }

    public function studi($mahasiswa = null, $tahun = null, $kuliah = null)
    {
        $this->db->select('krs.*, mata_kuliah.kode, mata_kuliah.nama AS kuliah, mata_kuliah.sks,
            mahasiswa.nim, mahasiswa.nama, tahun_akademik.tahun, tahun_akademik.semester');
        $this->db->join('mata_kuliah', 'mata_kuliah.id = krs.mata_kuliah_id');
        $this->db->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id');
        $this->db->join('tahun_akademik', 'tahun_akademik.id = krs.tahun_id');
        if ($mahasiswa !== null) {
            $this->db->where('krs.mahasiswa_id', $mahasiswa);
        }
        if ($tahun !== null) {
            $this->db->where('krs.tahun_id', $tahun);
        }
        if ($kuliah !== null) {
            $this->db->where('krs.mata_kuliah_id', $kuliah);
        }
        return $this->db->order_by('tahun_akademik.tahun, tahun_akademik.semester DESC, mata_kuliah.kode, mahasiswa.nim')
            ->get('krs')->result_array();
    }
}
