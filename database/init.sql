CREATE DATABASE IF NOT EXISTS db_dahlia;
USE db_dahlia;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role VARCHAR(30) DEFAULT 'anggota',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS anggota;
CREATE TABLE anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(30) NOT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    ttl VARCHAR(100) NOT NULL,
    hobi VARCHAR(100) NOT NULL,
    makanan_favorit VARCHAR(100) NOT NULL,
    foto LONGTEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Login default -> Username: admin | Password: password
INSERT INTO users (username, password, nama_lengkap, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator Kelompok', 'admin')
ON DUPLICATE KEY UPDATE username = username;

-- Data profil anggota kelompok (ganti NIM sesuai data asli atau edit lewat web)
INSERT INTO anggota (nim, nama_lengkap, ttl, hobi, makanan_favorit, foto) VALUES
('102022400043', 'Muhammad Ridha Anggara', 'Kota Bogor, 2 Januari 2006', 'Makan', 'Martabak', 'ridha.jpg'),
('102022400123', 'Rayyan Fatih', 'Madiun, 24 Oktober 2005', 'Dengerin Musik', 'Yang halal dan nikmat', 'rayyan.jpg'),
('102022400189', 'Cedric Satria Wibawa', 'Sukoharjo, 3 November 2005', 'Drumband', 'Sate Kronyos Khas Solo', 'cedric.jpg'),
('102022400203', 'Rizky Firman Nanda', 'Jakarta, 21 Juli 2006', 'Makan', 'Martabak', 'rizky.jpg');