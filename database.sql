-- Tahap A: database dan tabel
DROP DATABASE IF EXISTS db_kereta_x;
CREATE DATABASE db_kereta_x;

USE db_kereta_x;

-- Tabel induk
CREATE TABLE kereta (
    id_kereta   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama_kereta VARCHAR(50)  NOT NULL UNIQUE,
    PRIMARY KEY (id_kereta)
) ENGINE=InnoDB;

-- Tabel anak
CREATE TABLE tiket (
    id_tiket  INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    kode      VARCHAR(10)   NOT NULL UNIQUE,
    rute      VARCHAR(100)  NOT NULL,
    harga     DECIMAL(10,2) NOT NULL,
    id_kereta INT UNSIGNED  NOT NULL,
    PRIMARY KEY (id_tiket),
    FOREIGN KEY (id_kereta) REFERENCES kereta(id_kereta)
) ENGINE=InnoDB;

-- Isi tabel induk lebih dahulu
INSERT INTO kereta (id_kereta, nama_kereta) VALUES
(1, 'Argo Bromo Anggrek'),
(2, 'Argo Parahyangan'),
(3, 'Taksaka'),
(4, 'Argo Dwipangga'),
(5, 'Argo Lawu'),
(6, 'Argo Wilis'),
(7, 'Argo Muria'),
(8, 'Argo Cheribon'),
(9, 'Argo Sindoro'),
(10, 'Cakrabuana'),
(11, 'Gumarang'),
(12, 'Lodaya'),
(13, 'Mutiara Selatan'),
(14, 'Sembrani'),
(15, 'Senja Utama Solo');

-- Isi tabel anak dengan satu perintah INSERT
INSERT INTO tiket (kode, rute, harga, id_kereta) VALUES
('ABA-01',  'Gambir - Surabaya Pasarturi', 600000, 1),
('ADWI-04', 'Gambir - Solo Balapan',       550000, 4),
('ALW-01',  'Gambir - Solo Balapan',       500000, 5),
('PRH-01',  'Gambir - Bandung',            160000, 2),
('PRH-02',  'Gambir - Cimahi',             150000, 2),
('TKS-01',  'Gambir - Yogyakarta',         400000, 3),
('AW-01',   'Gambir - Malang',             650000, 6),
('AMU-01',  'Gambir - Semarang Tawang',    450000, 7),
('ACH-01',  'Gambir - Cirebon',            200000, 8),
('ASD-01',  'Gambir - Purwokerto',         300000, 9),
('CKB-01',  'Gambir - Cirebon',            250000, 10),
('GMR-01',  'Gambir - Semarang Tawang',    400000, 11),
('LDY-01',  'Gambir - Bandung',            180000, 12),
('MTS-01',  'Gambir - Surabaya Gubeng',    600000, 13),
('SMB-01',  'Gambir - Surabaya Pasarturi', 650000, 14),
('SUS-01',  'Gambir - Solo Balapan',       500000, 15);