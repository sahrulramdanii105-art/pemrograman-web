<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h2>Selamat Datang</h2>
    <p>Username: <strong><?= htmlspecialchars($_SESSION["username"]) ?></strong></p>
    <p>Email: <strong><?= htmlspecialchars($_SESSION["email"]) ?></strong></p>
    <a class="btn" href="logout.php">Logout</a>
</div>
</body>
</html>