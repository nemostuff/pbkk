INSERT IGNORE INTO kategori (id, nama) VALUES (1,'Elektronik'), (2,'Pakaian Pria'), (3,'Pakaian Wanita'), (4,'Pakaian Anak'), (5,'Peralatan Olahraga');
INSERT IGNORE INTO barang (id,nama,keterangan,kategori_id,harga,stok,gambar) VALUES
    (1,'Sepatu Olahraga','Contoh sepatu untuk katalog praktikum.',5,325000,12,'sepatu.jpg'),
    (2,'Kamera Digital','Contoh kamera untuk katalog praktikum.',1,2400000,8,'kamera.jpg'),
    (3,'Ponsel Pintar','Contoh ponsel untuk katalog praktikum.',1,1750000,10,'hp.jpg'),
    (4,'Laptop','Contoh laptop untuk katalog praktikum.',1,6500000,6,'laptop.jpg');
INSERT IGNORE INTO users (nama,username,password,role) VALUES
    ('Administrator Demo','admin','$2y$10$RqCPhGrM6X55fiteqmgxaO178yGSNZAm5eOtRVGU3wVXdroe918Cm','admin');
