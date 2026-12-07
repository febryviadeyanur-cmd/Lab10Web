-- Praktikum 11: migrasi tabel users yang SUDAH berisi data (dari Praktikum 10).
-- Jalankan di phpMyAdmin pada database latihan_oop.
USE latihan_oop;

-- 1. Tambah kolom; password_hash dibuat nullable dulu karena baris lama belum punya hash
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- 2. Isi hash untuk akun lama (hash dari string acak -> akun lama tidak bisa login
--    sampai password-nya diganti). JANGAN mengisi dengan password teks biasa.
UPDATE users SET password_hash = '$2y$10$u0Lb0e.NN.srcCpWKn6mvu/rgT1abOOSJ98mOrE6KO.YkoixMLIrO' WHERE password_hash IS NULL;

-- 3. Setelah semua baris terisi, ubah menjadi NOT NULL
ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;

-- 4. Pastikan email unik (lewati jika sudah ada; abaikan error "Duplicate key name")
-- ALTER TABLE users ADD UNIQUE KEY uq_users_email (email);

-- Pengayaan role: jadikan satu akun (yang sudah diregistrasi) sebagai admin
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
