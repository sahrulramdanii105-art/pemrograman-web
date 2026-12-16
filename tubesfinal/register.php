<?php
session_start();
require "koneksi.php";
require "fungsi.php";
require "wa.php";

$error = "";
$sukses = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama       = trim($_POST["nama"]);
    $email      = trim($_POST["email"]);
    $no_wa      = normalisasiNomor($_POST["no_wa"]);
    $password   = $_POST["password"];
    $konfirmasi = $_POST["konfirmasi"];

    if ($nama == "" || $email == "" || $no_wa == "" || $password == "" || $konfirmasi == "") {
        $error = "Semua kolom wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif (!preg_match("/^62[0-9]{8,13}$/", $no_wa)) {
        $error = "Nomor WhatsApp tidak valid. Contoh: 081234567890";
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

            $stmt = mysqli_prepare($conn, "INSERT INTO users (nama, email, no_wa, password) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $no_wa, $hash);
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
    <link rel="stylesheet" href="tema.css">
</head>
<body>
    <div class="auth">

        <!-- Kiri: kotak-kotak berwarna -->
        <div class="auth-kiri">
            <section class="kotak hero-kecil">
                <p class="label">Gratis untuk mahasiswa</p>
                <h2>Mulai atur kuliahmu <span class="terang">hari ini.</span></h2>
                <p class="deskripsi">Buat akun, lalu semua tugas dan jadwalmu tersimpan rapi. Pengingat dikirim langsung ke WhatsApp.</p>
            </section>

            <div class="baris-dua">
                <section class="kotak mini warna-hijau">
                    <h3>Beres? Tinggal klik.</h3>
                    <p>Tugas jadi abu-abu, hati jadi tenang.</p>
                </section>
                <section class="kotak mini warna-ungu">
                    <h3>Prioritas otomatis</h3>
                    <div class="lampu kecil">
                        <span class="merah"></span>
                        <span class="kuning"></span>
                        <span class="hijau"></span>
                    </div>
                </section>
            </div>
        </div>

        <!-- Kanan: form daftar -->
        <div class="kotak auth-form">
            <div class="kotak-form">
                <a href="index.html" class="merek-form">
                    <img src="logo-icon.png" alt="Logo" class="logo-form">
                    <span class="nama-situs">Pengingat <span class="biru">Tugas</span> &amp; <span class="ungu">Kuliah</span></span>
                </a>

                <h1>Buat akun baru</h1>
                <p class="sub">Isi data di bawah untuk mulai.</p>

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

                    <label for="no_wa">Nomor WhatsApp</label>
                    <input type="text" id="no_wa" name="no_wa" placeholder="081234567890">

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
