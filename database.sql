
CREATE DATABASE db_hotel;

USE db_hotel;

-- TABEL ADMIN
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- TABEL KAMAR
CREATE TABLE kamar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nomor_kamar VARCHAR(20) NOT NULL UNIQUE,
    tipe_kamar VARCHAR(100) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    kapasitas INT NOT NULL,
    fasilitas TEXT,
    status ENUM('Tersedia','Perbaikan')
    DEFAULT 'Tersedia'
);

-- TABEL TAMU
CREATE TABLE tamu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    telepon VARCHAR(20),
    alamat TEXT
);

-- TABEL PEMESANAN
CREATE TABLE pemesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_booking VARCHAR(30) NOT NULL UNIQUE,
    tamu_id INT NOT NULL,
    kamar_id INT NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    jumlah_tamu INT NOT NULL,
    total_harga DECIMAL(12,2) NOT NULL,
    status ENUM(
        'Menunggu',
        'Dikonfirmasi',
        'Check-in',
        'Selesai',
        'Dibatalkan'
    ) DEFAULT 'Menunggu',
    tanggal_pesan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (tamu_id) REFERENCES tamu(id),
    FOREIGN KEY (kamar_id) REFERENCES kamar(id)
);

-- DATA KAMAR AWAL
INSERT INTO kamar
(nomor_kamar, tipe_kamar, harga, kapasitas, fasilitas)
VALUES
('101','Standard',250000,2,'AC, WiFi, TV'),
('102','Standard',250000,2,'AC, WiFi, TV'),
('201','Deluxe',400000,2,'AC, WiFi, TV, Sarapan'),
('202','Deluxe',400000,3,'AC, WiFi, TV, Sarapan'),
('301','Suite',750000,4,'AC, WiFi, TV, Ruang Tamu');
