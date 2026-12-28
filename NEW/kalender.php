<?php
session_start();
require "koneksi.php";
require "fungsi.php";
cekLogin();

$user_id = $_SESSION["user_id"];

// ===== Tentukan bulan & tahun yang ditampilkan (dari link ?bulan=..&tahun=..) =====
$bulan = date("n");
$tahun = date("Y");

if (isset($_GET["bulan"]) && isset($_GET["tahun"])) {
    $bulan = (int) $_GET["bulan"];
    $tahun = (int) $_GET["tahun"];
}

// mktime merapikan angka, misalnya bulan 13 otomatis jadi Januari tahun depan
$pertama = mktime(0, 0, 0, $bulan, 1, $tahun);
$bulan   = (int) date("n", $pertama);
$tahun   = (int) date("Y", $pertama);

$sebelum = mktime(0, 0, 0, $bulan - 1, 1, $tahun);
$berikut = mktime(0, 0, 0, $bulan + 1, 1, $tahun);

$namaBulan = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni",
              "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

// ===== Ambil tugas yang deadline-nya di bulan ini =====
$stmt = mysqli_prepare($conn,
    "SELECT nama, deadline, selesai FROM tugas
     WHERE user_id = ? AND MONTH(deadline) = ? AND YEAR(deadline) = ?");
mysqli_stmt_bind_param($stmt, "iii", $user_id, $bulan, $tahun);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

// Kelompokkan tugas per tanggal: $perHari[15] = daftar tugas di tanggal 15
$perHari = [];
while ($t = mysqli_fetch_assoc($hasil)) {
    $tanggal = (int) date("j", strtotime($t["deadline"]));
    $perHari[$tanggal][] = $t;
}

$jumlahHari = (int) date("t", $pertama);        // jumlah hari dalam bulan ini
$geser      = (int) date("N", $pertama) - 1;    // 0 = Senin, 6 = Minggu

$halaman = "kalender";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalender</title>
    <link rel="stylesheet" href="app.css">
</head>
<body>

    <?php include "sidebar.php"; ?>

    <main class="konten">

        <div class="judul-halaman">
            <div>
                <h1>Kalender</h1>
                <p class="sub">Deadline tugas ditampilkan sesuai tanggalnya.</p>
            </div>
            <img src="logo-icon.png" alt="Logo" class="logo-kanan">
        </div>

        <div class="card">
            <div class="kepala-kalender">
                <a class="btn-kecil" href="kalender.php?bulan=<?php echo date("n", $sebelum); ?>&tahun=<?php echo date("Y", $sebelum); ?>">‹ Sebelumnya</a>
                <h3><?php echo $namaBulan[$bulan] . " " . $tahun; ?></h3>
                <a class="btn-kecil" href="kalender.php?bulan=<?php echo date("n", $berikut); ?>&tahun=<?php echo date("Y", $berikut); ?>">Berikutnya ›</a>
            </div>

            <div class="kalender">
                <div class="nama-hari">Sen</div>
                <div class="nama-hari">Sel</div>
                <div class="nama-hari">Rab</div>
                <div class="nama-hari">Kam</div>
                <div class="nama-hari">Jum</div>
                <div class="nama-hari">Sab</div>
                <div class="nama-hari">Min</div>

                <?php
                // Kotak kosong sebelum tanggal 1
                for ($i = 0; $i < $geser; $i++) {
                    echo "<div></div>";
                }

                // Kotak untuk setiap tanggal
                for ($d = 1; $d <= $jumlahHari; $d++) {
                    $kelas = "tanggal";
                    if ($d == date("j") && $bulan == date("n") && $tahun == date("Y")) {
                        $kelas = "tanggal hari-ini";
                    }

                    echo "<div class='" . $kelas . "'><b>" . $d . "</b>";

                    if (isset($perHari[$d])) {
                        foreach ($perHari[$d] as $t) {
                            if ($t["selesai"] == 1) {
                                $warna = "hijau";
                            } else {
                                $warna = "merah";
                            }
                            echo "<span class='badge " . $warna . "'>" . e($t["nama"]) . "</span>";
                        }
                    }

                    echo "</div>";
                }
                ?>
            </div>
        </div>
    </main>

</body>
</html>
