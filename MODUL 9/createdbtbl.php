<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "web_praktikum";

$conn = mysqli_connect($host, $user, $pass);

$sql_db = "CREATE DATABASE IF NOT EXISTS $dbname";
if (mysqli_query($conn, $sql_db)) {
    echo "Database '$dbname' berhasil dibuat.<br>";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_select_db($conn, $dbname);

$sql_tabel = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    email VARCHAR(100),
    password VARCHAR(255)
)";

if (mysqli_query($conn, $sql_tabel)) {
    echo "Tabel 'users' berhasil dibuat.";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
