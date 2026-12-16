-- Jalankan di phpMyAdmin (tab SQL)
CREATE DATABASE IF NOT EXISTS pengingat_kuliah;
USE pengingat_kuliah;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE tugas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nama VARCHAR(150) NOT NULL,
    matkul VARCHAR(100) NOT NULL,
    deadline DATETIME NOT NULL,
    selesai TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE jadwal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    hari VARCHAR(10) NOT NULL,
    mulai TIME NOT NULL,
    selesai TIME NOT NULL,
    matkul VARCHAR(100) NOT NULL,
    ruang VARCHAR(50) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
