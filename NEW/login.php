<?php
session_start();
require "koneksi.php";
require "fungsi.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($email == "" || $password == "") {
        $error = "Email dan password wajib diisi.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, nama, password FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $user  = mysqli_fetch_assoc($hasil);

        // Cocokkan password dengan hash di database
        if ($user && password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["nama"]    = $user["nama"];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Email atau password salah.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Pengingat Tugas & Kuliah</title>
    <link rel="stylesheet" href="tema.css">
</head>
<body>
    <div class="auth">

        <!-- Kiri: kotak-kotak berwarna -->
        <div class="auth-kiri">
            <section class="kotak hero-kecil">
                <p class="label">Selamat datang kembali</p>
                <h2>Jangan sampai ada tugas yang <span class="terang">terlewat.</span></h2>
                <p class="deskripsi">Satu tempat untuk semua tugas, deadline, dan jadwal kuliahmu.</p>
            </section>

            <div class="baris-dua">
                <section class="kotak mini warna-biru">
                    <h3>Daftar Tugas</h3>
                    <div class="kisi">
                        <i></i><i></i><i></i><i></i><i></i><i></i><i></i>
                        <i></i><i class="mr"></i><i></i><i></i><i></i><i></i><i></i>
                        <i></i><i></i><i></i><i class="ku"></i><i></i><i></i><i></i>
                        <i></i><i></i><i></i><i></i><i></i><i class="hj"></i><i></i>
                    </div>
                </section>
                <section class="kotak mini warna-ungu">
                    <h3>Jadwal Kuliah</h3>
                    <div class="kisi">
                        <i class="pt"></i><i></i><i class="pt"></i><i></i><i class="pt"></i><i></i><i></i>
                        <i></i><i class="pt"></i><i></i><i class="pt"></i><i></i><i></i><i></i>
                        <i class="pt"></i><i></i><i></i><i class="pt"></i><i></i><i class="pt"></i><i></i>
                        <i></i><i></i><i class="pt"></i><i></i><i class="pt"></i><i></i><i></i>
                    </div>
                </section>
            </div>
        </div>

        <!-- Kanan: form login -->
        <div class="kotak auth-form">
            <div class="kotak-form">
                <a href="index.html" class="merek-form">
                    <img src="logo-icon.png" alt="Logo" class="logo-form">
                    <span class="nama-situs">Pengingat <span class="biru">Tugas</span> &amp; <span class="ungu">Kuliah</span></span>
                </a>

                <h1>Masuk ke akunmu</h1>
                <p class="sub">Lihat tugas dan jadwalmu hari ini.</p>

                <?php if ($error != "") { ?>
                    <div class="alert alert-error tampil"><?php echo e($error); ?></div>
                <?php } ?>

                <form method="POST" action="">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="nama@email.com">

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password">

                    <button type="submit">Login</button>
                </form>

                <p class="tengah">Belum punya akun? <a href="register.php" class="link">Daftar di sini</a></p>
            </div>
        </div>

    </div>
</body>
</html>
