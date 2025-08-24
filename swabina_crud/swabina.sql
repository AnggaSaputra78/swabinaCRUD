-- swabina.sql - Struktur tabel & contoh data untuk aplikasi CRUD
CREATE DATABASE IF NOT EXISTS swabina_crud CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE swabina_crud;

DROP TABLE IF EXISTS karyawan;
CREATE TABLE karyawan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  jabatan VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  telepon VARCHAR(20) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contoh data awal
INSERT INTO karyawan (nama, jabatan, email, telepon) VALUES
('Rina Pratiwi', 'Staff HR', 'rina.hr@swabina.co.id', '081234567890'),
('Budi Santoso', 'Teknisi', 'budi.teknisi@swabina.co.id', '082233445566'),
('Siti Aisyah', 'Administrasi', 'siti.admin@swabina.co.id', '081298765432');
