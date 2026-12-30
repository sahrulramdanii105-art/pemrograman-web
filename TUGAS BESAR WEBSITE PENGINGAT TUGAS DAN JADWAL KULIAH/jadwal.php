<?php
session_start();
require "koneksi.php";
require "fungsi.php";
cekLogin();

$user_id = $_SESSION["user_id"];
$error = "";

// ===== Proses form (tambah, hapus) =====
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if ($_POST["aksi"] == "tambah") {
        $hari    = $_POST["hari"];
        $mulai   = $_POST["mulai"];
        $selesai = $_POST["selesai"];
        $matkul  = trim($_POST["matkul"]);
        $ruang   = trim($_POST["ruang"]);

        if ($selesai <= $mulai) {
            $error = "Jam selesai harus setelah jam mulai.";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO jadwal (user_id, hari, mulai, selesai, matkul, ruang) VALUES (?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "isssss", $user_id, $hari, $mulai, $selesai, $matkul, $ruang);
            mysqli_stmt_execute($stmt);

            header("Location: jadwal.php");
            exit;
        }
    }

    if ($_POST["aksi"] == "hapus") {
        $id = $_POST["id"];
        $stmt = mysqli_prepare($conn, "DELETE FROM jadwal WHERE id = ? AND user_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
        mysqli_stmt_execute($stmt);

        header("Location: jadwal.php");
        exit;
    }
}

// ===== Ambil jadwal, urut dari Senin lalu jam mulai =====
$stmt = mysqli_prepare($conn,
    "SELECT * FROM jadwal WHERE user_id = ?
     ORDER BY FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), mulai ASC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$halaman = "jadwal";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kuliah</title>
    <link rel="stylesheet" href="app.css">
</head>
<body>

    <?php include "sidebar.php"; ?>

    <main class="konten">

        <div class="judul-halaman">
            <div>
                <h1>Jadwal Kuliah</h1>
                <p class="sub">Atur jadwal mata kuliah setiap minggu.</p>
            </div>
            <img src="logo-icon.png" alt="Logo" class="logo-kanan">
        </div>

        <div class="card s-ungu">
            <h3>Tambah Jadwal</h3>

            <?php if ($error != "") { ?>
                <p class="pesan-error"><?php echo e($error); ?></p>
            <?php } ?>

            <form method="POST" action="" class="form-tambah">
                <input type="hidden" name="aksi" value="tambah">
                <select name="hari">
                    <option>Senin</option>
                    <option>Selasa</option>
                    <option>Rabu</option>
                    <option>Kamis</option>
                    <option>Jumat</option>
                    <option>Sabtu</option>
                </select>
                <input type="time" name="mulai" required>
                <input type="time" name="selesai" required>
                <input type="text" name="matkul" placeholder="Mata kuliah" required>
                <input type="text" name="ruang" placeholder="Ruang (mis. A4)" required>
                <button type="submit">Tambah Jadwal</button>
            </form>
        </div>

        <div class="card mt">
            <h3>Jadwal Mingguan</h3>
            <div class="tabel-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Mata Kuliah</th>
                            <th>Ruang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $jumlah = 0;
                        while ($j = mysqli_fetch_assoc($hasil)) {
                            $jumlah++;
                        ?>
                        <tr class="baris-ungu">
                            <td><?php echo e($j["hari"]); ?></td>
                            <td><?php echo substr($j["mulai"], 0, 5) . " - " . substr($j["selesai"], 0, 5); ?></td>
                            <td><?php echo e($j["matkul"]); ?></td>
                            <td><?php echo e($j["ruang"]); ?></td>
                            <td>
                                <form method="POST" action="" class="inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id" value="<?php echo $j["id"]; ?>">
                                    <button type="submit" class="btn-kecil hapus">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        <?php
                        }

                        if ($jumlah == 0) {
                            echo "<tr><td colspan='5'>Belum ada jadwal. Tambahkan lewat form di atas.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>
