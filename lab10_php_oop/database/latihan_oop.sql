-- Database Praktikum 10: PHP OOP dan Framework Modular
CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

DROP TABLE IF EXISTS artikel;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS users;

-- Tabel pada modul 5.3 (+ kolom alamat dari project CRUD Praktikum 9)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    alamat VARCHAR(255) NULL,
    -- Praktikum 11: autentikasi dan hak akses
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

-- Tabel untuk modul kategori (Latihan Pengayaan D)
CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(60) NOT NULL UNIQUE,
    deskripsi VARCHAR(255) NULL
);

-- Tabel untuk modul artikel (Latihan Pengayaan B & C)
CREATE TABLE artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    kategori_id INT NULL,
    status ENUM('draft','terbit') NOT NULL DEFAULT 'draft',
    tag VARCHAR(255) NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_artikel_kategori FOREIGN KEY (kategori_id)
        REFERENCES kategori(id) ON DELETE SET NULL
);

-- Akun contoh memakai hash dari string acak (password aslinya tidak diketahui),
-- jadi tidak bisa dipakai login. Buat akun uji lewat halaman /auth/register.
INSERT INTO users (nama, email, alamat, password_hash, role) VALUES
('Febryvia Deya', 'febryvia@example.com', 'Bekasi, Jawa Barat', '$2y$10$u0Lb0e.NN.srcCpWKn6mvu/rgT1abOOSJ98mOrE6KO.YkoixMLIrO', 'user'),
('Budi Santoso', 'budi@example.com', 'Cikarang', '$2y$10$u0Lb0e.NN.srcCpWKn6mvu/rgT1abOOSJ98mOrE6KO.YkoixMLIrO', 'user'),
('Siti Aminah', 'siti@example.com', NULL, '$2y$10$u0Lb0e.NN.srcCpWKn6mvu/rgT1abOOSJ98mOrE6KO.YkoixMLIrO', 'user');

INSERT INTO kategori (nama, deskripsi) VALUES
('Teknologi', 'Berita dan tutorial teknologi'),
('Pendidikan', 'Informasi seputar perkuliahan'),
('Lainnya', 'Artikel umum');

INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES
('Mengenal PHP OOP', 1, 'terbit', 'PHP,OOP', 'Class adalah cetak biru object. Object adalah instance dari class.'),
('Tips Praktikum Pemrograman Web', 2, 'draft', 'Web', 'Kerjakan latihan secara berurutan dan simpan hasilnya di Git.');
