-- Untuk database yang SUDAH ada (kamu sudah punya akun, tugas, dan jadwal).
-- Jalankan di phpMyAdmin: pilih database pengingat_kuliah, tab SQL.

-- 1. Tambah kolom nomor WhatsApp di tabel users
ALTER TABLE users ADD COLUMN no_wa VARCHAR(20) NOT NULL DEFAULT '' AFTER email;

-- 2. Tabel catatan pesan yang sudah terkirim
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
