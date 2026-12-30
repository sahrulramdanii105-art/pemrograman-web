-- Untuk instalasi BARU. Jalankan di phpMyAdmin (tab SQL)
CREATE DATABASE IF NOT EXISTS pengingat_kuliah;
USE pengingat_kuliah;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    no_wa VARCHAR(20) NOT NULL DEFAULT '',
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

-- Catatan pesan WhatsApp yang sudah dikirim (supaya tidak terkirim dobel)
CREATE TABLE notifikasi_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tugas_id INT NULL,
    jenis VARCHAR(20) NOT NULL,
    tanggal DATE NOT NULL,
    dikirim_pada DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (tugas_id) REFERENCES tugas(id) ON DELETE CASCADE
);
