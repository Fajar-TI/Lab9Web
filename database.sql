-- Jalankan di phpMyAdmin atau: mysql -u root < database.sql
-- Jika project CRUD praktikum sebelumnya sudah punya tabel sendiri,
-- sesuaikan nama tabel/kolom pada modules/user/*.php dan views/dashboard.php.
CREATE DATABASE IF NOT EXISTS db_latihan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_latihan;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (nama, email) VALUES
    ('Rina Putri', 'rina@contoh.ac.id'),
    ('Budi Santoso', 'budi@contoh.ac.id');
