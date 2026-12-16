<?php
session_start();
require "koneksi.php";
require "fungsi.php";

$error = "";
$sukses = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama       = trim($_POST["nama"]);
    $email      = trim($_POST["email"]);
    $password   = $_POST["password"];
    $konfirmasi = $_POST["konfirmasi"];

    if ($nama == "" || $email == "" || $password == "" || $konfirmasi == "") {
        $error = "Semua kolom wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } elseif ($password != $konfirmasi) {
        $error = "Ulangi password tidak sama.";
    } else {
        // Cek apakah email sudah terdaftar
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = "Email sudah terdaftar. Silakan login.";
        } else {
            // Password disimpan dalam bentuk hash, bukan teks asli
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($conn, "INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $hash);
            mysqli_stmt_execute($stmt);

            $sukses = "Akun berhasil dibuat. Silakan login.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | Pengingat Tugas & Kuliah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth">

        <!-- Kolom kiri: penjelasan -->
        <div class="auth-info">
            <h2>Mulai atur kuliahmu <span class="terang">hari ini.</span></h2>
            <p>Buat akun gratis dan semua tugas serta jadwalmu tersimpan rapi.</p>

            <ul class="poin">
                <li>Tandai tugas selesai dengan satu klik</li>
                <li>Password disimpan dalam bentuk terenkripsi</li>
                <li>Data tiap akun terpisah dan pribadi</li>
            </ul>
        </div>

        <!-- Kolom kanan: form daftar -->
        <div class="auth-form">
            <div class="kotak-form">
                <a href="index.html" class="nama-form">Pengingat <span class="biru">Tugas</span> &amp; <span class="ungu">Kuliah</span></a>

                <h1>Buat akun baru</h1>
                <p class="sub">Isi data di bawah untuk mulai memakai aplikasi.</p>

                <?php if ($error != "") { ?>
                    <div class="alert alert-error tampil"><?php echo e($error); ?></div>
                <?php } ?>

                <?php if ($sukses != "") { ?>
                    <div class="alert alert-sukses tampil"><?php echo e($sukses); ?></div>
                <?php } ?>

                <form method="POST" action="">
                    <label for="nama">Nama lengkap</label>
                    <input type="text" id="nama" name="nama" placeholder="Nama kamu">

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="nama@email.com">

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Minimal 6 karakter">

                    <label for="konfirmasi">Ulangi password</label>
                    <input type="password" id="konfirmasi" name="konfirmasi" placeholder="Ketik password lagi">

                    <button type="submit">Daftar</button>
                </form>

                <p class="tengah">Sudah punya akun? <a href="login.php" class="link">Login di sini</a></p>
            </div>
        </div>

    </div>
</body>
</html>