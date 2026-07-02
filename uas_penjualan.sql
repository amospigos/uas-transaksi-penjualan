CREATE DATABASE uas_penjualan;
USE uas_penjualan;

-- Tabel Users untuk Login & Registrasi
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    PASSWORD VARCHAR(255) NOT NULL
);

-- Tabel Transaksi Penjualan (Kategori 5) - REVISI TANPA BUKTI FOTO
CREATE TABLE transaksi (
    id VARCHAR(50) PRIMARY KEY, -- Mengakomodasi NIM Mahasiswa sebagai ID di baris pertama
    nama_barang VARCHAR(100) NOT NULL,
    kategori_barang VARCHAR(50) NOT NULL,
    jumlah INT NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    tanggal_transaksi DATE NOT NULL
);

USE uas_penjualan;

-- 1. Menambahkan kolom harga_satuan ke dalam tabel transaksi
ALTER TABLE transaksi ADD COLUMN harga_satuan DECIMAL(10,2) NOT NULL AFTER jumlah;

-- 2. (Opsional) Jika Anda ingin memastikan tipe data total_harga sudah sesuai
ALTER TABLE transaksi MODIFY COLUMN total_harga DECIMAL(10,2) NOT NULL;

Select * from transaksi;
SELECT * FROM users;