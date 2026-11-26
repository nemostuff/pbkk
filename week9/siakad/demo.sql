INSERT IGNORE INTO jurusan (id, kode, nama) VALUES (1,'TI','Teknologi Informasi');
INSERT IGNORE INTO prodi (id, kode, nama, jenjang, jurusan_id) VALUES (1,'IF','Informatika','S1',1);
INSERT IGNORE INTO dosen (id, nidn, nama, email) VALUES (1,'0000000001','Dosen Demo','dosen@example.test');
INSERT IGNORE INTO mata_kuliah (id, kode, nama, sks, semester, prodi_id, dosen_id) VALUES
  (1,'IF101','Pemrograman Web',3,1,1,1),
  (2,'IF102','Basis Data',2,1,1,1),
  (3,'IF103','Algoritma',3,1,1,1);
INSERT IGNORE INTO mahasiswa (id, nim, nama, prodi_id, alamat, email) VALUES
  (1,'20260001','Mahasiswa Demo',1,'Alamat data contoh','mahasiswa@example.test');
INSERT IGNORE INTO tahun_akademik (id, tahun, semester, status) VALUES (1,'2026/2027','Ganjil','Aktif');
INSERT IGNORE INTO krs (id, mahasiswa_id,tahun_id,mata_kuliah_id,nilai) VALUES (1,1,1,1,'A'),(2,1,1,2,'B');
INSERT IGNORE INTO identitas (id,nama,alamat,email) VALUES (1,'Kampus Demo','Alamat data contoh','kampus@example.test');
INSERT IGNORE INTO tentang (id,judul,isi) VALUES (1,'Tentang Kampus','Portal contoh untuk praktikum sistem informasi akademik.');
INSERT IGNORE INTO informasi (id,judul,tanggal,isi) VALUES (1,'Pengisian KRS Semester Ganjil','2026-08-24','Mahasiswa dapat memeriksa mata kuliah yang telah tercatat pada KRS.');
INSERT IGNORE INTO users (username,nama,password,email,level) VALUES
  ('admin','Administrator Demo','$2y$10$IdfwZE7K9vOjH.JE7Rn71um4zrdULVXd22nHFDL7VUfuZI6P.q7Ve','admin@example.test','admin');
