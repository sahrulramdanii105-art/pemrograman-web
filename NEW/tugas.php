<?php
session_start();
require "koneksi.php";
require "fungsi.php";
cekLogin();

$user_id = $_SESSION["user_id"];

// ===== Proses form (tambah, ubah status, hapus) =====
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if ($_POST["aksi"] == "tambah") {
        $nama     = trim($_POST["nama"]);
        $matkul   = trim($_POST["matkul"]);
        $deadline = date("Y-m-d H:i:s", strtotime($_POST["deadline"]));

        $stmt = mysqli_prepare($conn, "INSERT INTO tugas (user_id, nama, matkul, deadline) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isss", $user_id, $nama, $matkul, $deadline);
        mysqli_stmt_execute($stmt);
    }

    if ($_POST["aksi"] == "status") {
        $id = $_POST["id"];
        $stmt = mysqli_prepare($conn, "UPDATE tugas SET selesai = 1 - selesai WHERE id = ? AND user_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
        mysqli_stmt_execute($stmt);
    }

    if ($_POST["aksi"] == "hapus") {
        $id = $_POST["id"];
        $stmt = mysqli_prepare($conn, "DELETE FROM tugas WHERE id = ? AND user_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
        mysqli_stmt_execute($stmt);
    }

    // Kembali ke halaman ini supaya form tidak terkirim dua kali saat di-refresh
    header("Location: tugas.php");
    exit;
}

// ===== Ambil semua tugas milik user, urut dari deadline terdekat =====
$stmt = mysqli_prepare($conn, "SELECT * FROM tugas WHERE user_id = ? ORDER BY deadline ASC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$halaman = "tugas";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tugas</title>
    <link rel="stylesheet" href="app.css">
</head>
<body>

    <?php include "sidebar.php"; ?>

    <main class="konten">

        <div class="judul-halaman">
            <div>
                <h1>Daftar Tugas</h1>
                <p class="sub">Warna baris dihitung otomatis dari deadline.</p>
            </div>
            <img src="logo-icon.png" alt="Logo" class="logo-kanan">
        </div>

        <div class="keterangan">
            <span class="kotak merah"></span> Tinggi / Terlambat (2 hari atau kurang)
            <span class="kotak kuning"></span> Sedang (2 sampai 4 hari)
            <span class="kotak hijau"></span> Rendah (lebih dari 4 hari)
            <span class="kotak abu"></span> Selesai
        </div>

        <div class="card s-biru">
            <h3>Tambah Tugas</h3>
            <form method="POST" action="" class="form-tambah">
                <input type="hidden" name="aksi" value="tambah">
                <input type="text" name="nama" placeholder="Nama tugas" required>
                <input type="text" name="matkul" placeholder="Mata kuliah" required>
                <input type="datetime-local" name="deadline" required>
                <button type="submit">Tambah Tugas</button>
            </form>
        </div>

        <div class="card mt">
            <h3>Semua Tugas</h3>
            <div class="tabel-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Tugas</th>
                            <th>Mata Kuliah</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($t = mysqli_fetch_assoc($hasil)) {

                            // Tentukan warna baris
                            if ($t["selesai"] == 1) {
                                $kelasBaris = "baris-abu";
                            } else {
                                $kelasBaris = "baris-" . warnaPrioritas(hitungPrioritas($t["deadline"]));
                            }
                        ?>
                        <tr class="<?php echo $kelasBaris; ?>">
                            <td><?php echo $no; ?></td>
                            <td><?php echo e($t["nama"]); ?></td>
                            <td><?php echo e($t["matkul"]); ?></td>
                            <td><?php echo formatTanggal($t["deadline"]); ?></td>
                            <td>
                                <?php if ($t["selesai"] == 1) { ?>
                                    <span class="badge hijau">Selesai</span>
                                <?php } else { ?>
                                    <span class="badge merah">Belum Selesai</span>
                                <?php } ?>
                            </td>
                            <td>
                                <form method="POST" action="" class="inline">
                                    <input type="hidden" name="aksi" value="status">
                                    <input type="hidden" name="id" value="<?php echo $t["id"]; ?>">
                                    <button type="submit" class="btn-kecil">
                                        <?php if ($t["selesai"] == 1) { echo "Batal"; } else { echo "Selesai"; } ?>
                                    </button>
                                </form>
                                <form method="POST" action="" class="inline" onsubmit="return confirm('Hapus tugas ini?')">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id" value="<?php echo $t["id"]; ?>">
                                    <button type="submit" class="btn-kecil hapus">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        <?php
                            $no++;
                        }

                        if ($no == 1) {
                            echo "<tr><td colspan='6'>Belum ada tugas. Tambahkan lewat form di atas.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>
