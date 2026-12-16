<?php
include 'koneksi.php';

$name     = mysqli_real_escape_string($conn, $_POST['name']);
$email    = mysqli_real_escape_string($conn, $_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";

if (mysqli_query($conn, $query)) {
    echo "Data berhasil disimpan! <br><a href='index.php'>Kembali ke Data Pengguna</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>