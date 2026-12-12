-- Referensi skema database project lab10_php_oop (database: latihan1).
-- Jalankan hanya bagian yang belum ada. Sesuaikan jika skema lo berbeda.
CREATE DATABASE IF NOT EXISTS latihan1;
USE latihan1;

-- Praktikum 9 dan 10: data barang
CREATE TABLE IF NOT EXISTS data_barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga_jual INT NOT NULL DEFAULT 0,
    harga_beli INT NOT NULL DEFAULT 0,
    stok INT NOT NULL DEFAULT 0,
    gambar VARCHAR(255) NOT NULL DEFAULT ''
);

-- Praktikum 11: pengguna (autentikasi)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);
-- Jika tabel users sudah ada (dari Latihan 3) dan masih kosong, gunakan ini:
-- ALTER TABLE users
--     ADD COLUMN password_hash VARCHAR(255) NOT NULL,
--     ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Praktikum 10 (pengayaan) dan 11: artikel
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    judul VARCHAR(150) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'draft',
    tag VARCHAR(255) NOT NULL DEFAULT '',
    isi TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_artikel_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Menjadikan akun uji sebagai admin (daftar dulu lewat halaman registrasi):
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
