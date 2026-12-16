<?php
session_start();
require "koneksi.php";
require "fungsi.php";
require "wa.php";
cekLogin();

$user_id = $_SESSION["user_id"];
$nama    = $_SESSION["nama"];
$sukses  = "";
$error   = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ===== Simpan nomor WhatsApp =====
    if ($_POST["aksi"] == "simpan") {
        $no_wa = normalisasiNomor($_POST["no_wa"]);

        if (!preg_match("/^62[0-9]{8,13}$/", $no_wa)) {
            $error = "Nomor WhatsApp tidak valid. Contoh: 081234567890";
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE users SET no_wa = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "si", $no_wa, $user_id);
            mysqli_stmt_execute($stmt);

            $sukses = "Nomor WhatsApp berhasil disimpan.";
        }
    }

    // ===== Kirim pesan tes =====
    if ($_POST["aksi"] == "tes") {
        $stmt = mysqli_prepare($conn, "SELECT no_wa FROM users WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($baris["no_wa"] == "") {
            $error = "Simpan nomor WhatsApp dulu sebelum mengirim pesan tes.";
        } else {
            $hasil = kirimWA($baris["no_wa"], "*Tes pengingat*\n\nHalo " . $nama . ", notifikasi WhatsApp dari Pengingat Tugas & Kuliah sudah aktif.");

            if ($hasil["ok"]) {
                $sukses = "Pesan tes terkirim. Cek WhatsApp kamu.";
            } else {
                $error = "Gagal mengirim: " . $hasil["pesan"];
            }
        }
    }
}

// ===== Ambil nomor yang tersimpan =====
$stmt = mysqli_prepare($conn, "SELECT no_wa FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$noSekarang = $user["no_wa"];

$halaman = "pengaturan";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan</title>
    <link rel="stylesheet" href="app.css">
</head>
<body>

    <?php include "sidebar.php"; ?>

    <main class="konten">

        <div class="judul-halaman">
            <div>
                <h1>Pengaturan</h1>
                <p class="sub">Atur nomor WhatsApp untuk menerima pengingat.</p>
            </div>
            <img src="logo-icon.png" alt="Logo" class="logo-kanan">
        </div>

        <?php if ($error != "") { ?>
            <p class="pesan-error"><?php echo e($error); ?></p>
        <?php } ?>

        <?php if ($sukses != "") { ?>
            <p class="pesan-sukses"><?php echo e($sukses); ?></p>
        <?php } ?>

        <div class="card s-biru">
            <h3>Nomor WhatsApp</h3>
            <form method="POST" action="" class="form-tambah">
                <input type="hidden" name="aksi" value="simpan">
                <input type="text" name="no_wa" placeholder="081234567890" value="<?php echo e($noSekarang); ?>" required>
                <button type="submit">Simpan Nomor</button>
            </form>
        </div>

        <div class="card mt">
            <h3>Tes Notifikasi</h3>
            <p class="info">Kirim satu pesan percobaan ke nomor di atas untuk memastikan pengingat WhatsApp berfungsi.</p>
            <form method="POST" action="">
                <input type="hidden" name="aksi" value="tes">
                <button type="submit" class="btn-kecil tombol-tes">Kirim Pesan Tes</button>
            </form>
        </div>

        <div class="card mt s-ungu-muda">
            <h3>Kapan pengingat dikirim?</h3>
            <ul class="daftar-info">
                <li>Jadwal kuliah hari ini, setiap pagi mulai jam <?php echo JAM_JADWAL; ?>.00</li>
                <li>Deadline tugas: 2 hari sebelum, 1 hari sebelum, dan 6 jam terakhir</li>
                <li>Tugas yang sudah ditandai selesai tidak diingatkan lagi</li>
            </ul>
        </div>

    </main>

</body>
</html>
