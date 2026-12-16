<?php
// Pengaturan default XAMPP: user "root", password kosong
$conn = mysqli_connect("127.0.0.1", "root", "", "pengingat_kuliah");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Supaya jam sesuai waktu Indonesia (WIB)
date_default_timezone_set("Asia/Jakarta");
