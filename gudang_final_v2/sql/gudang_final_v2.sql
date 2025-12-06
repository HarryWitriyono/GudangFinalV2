-- SQL schema for Gudang Final v2

CREATE DATABASE IF NOT EXISTS gudang_final_v2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gudang_final_v2;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','staff') NOT NULL DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(50) NOT NULL UNIQUE,
    nama VARCHAR(150) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    satuan VARCHAR(50) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    barang_id INT NOT NULL,
    jenis ENUM('masuk','keluar') NOT NULL,
    jumlah INT NOT NULL,
    keterangan VARCHAR(255) DEFAULT '',
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_transaksi_barang FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE
);

-- User admin awal (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Administrator', 'admin@example.com', '$2y$10$gHnYy0dZxE5v0V0yj7L6GOKlpiusifmZQk1qzIgXeMZ4WJGB5BP7a', 'admin');
