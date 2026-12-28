<?php
session_start();
require "koneksi.php";
require "fungsi.php";
cekLogin();

$user_id = $_SESSION["user_id"];
$nama    = $_SESSION["nama"];

// ===== Sapaan sesuai jam =====
$jam = (int) date("H");

if ($jam < 11) {
    $waktu = "Pagi";
} elseif ($jam < 15) {
    $waktu = "Siang";
} elseif ($jam < 18) {
    $waktu = "Sore";
} else {
    $waktu = "Malam";
}

// ===== Ambil semua tugas milik user =====
$stmt = mysqli_prepare($conn, "SELECT * FROM tugas WHERE user_id = ? ORDER BY deadline ASC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$semuaTugas   = [];
$belumSelesai = [];

while ($t = mysqli_fetch_assoc($hasil)) {
    $semuaTugas[] = $t;
    if ($t["selesai"] == 0) {
        $belumSelesai[] = $t;
    }
}

$total         = count($semuaTugas);
$jumlahBelum   = count($belumSelesai);
$jumlahSelesai = $total - $jumlahBelum;

// ===== Jadwal hari ini =====
$namaHari = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
$hariIni  = $namaHari[date("w")];

$stmt = mysqli_prepare($conn, "SELECT * FROM jadwal WHERE user_id = ? AND hari = ? ORDER BY mulai ASC");
mysqli_stmt_bind_param($stmt, "is", $user_id, $hariIni);
mysqli_stmt_execute($stmt);
$hasilJadwal = mysqli_stmt_get_result($stmt);

$daftarJadwal = [];
while ($j = mysqli_fetch_assoc($hasilJadwal)) {
    $daftarJadwal[] = $j;
}

// ===== Susun notifikasi =====
$notifikasi = [];

if (count($daftarJadwal) > 0) {
    $teks = "";
    foreach ($daftarJadwal as $j) {
        $teks .= substr($j["mulai"], 0, 5) . " " . $j["matkul"] . " (" . $j["ruang"] . "), ";
    }
    $notifikasi[] = ["kelas" => "notif-ungu", "teks" => "Kuliah hari ini: " . rtrim($teks, ", ")];
}

foreach ($belumSelesai as $t) {
    $sisaJam = (strtotime($t["deadline"]) - time()) / 3600;

    if ($sisaJam < 0) {
        $notifikasi[] = ["kelas" => "notif-merah", "teks" => "Terlambat: " . $t["nama"] . " (" . $t["matkul"] . ")"];
    } else {
        $tahap = tahapDeadline($t["deadline"]);
        if ($tahap != "") {
            if ($tahap == "2hari") {
                $kelas = "notif-kuning";
            } else {
                $kelas = "notif-merah";
            }
            $notifikasi[] = ["kelas" => $kelas, "teks" => "Deadline " . labelTahap($tahap) . ": " . $t["nama"] . " (" . $t["matkul"] . "), " . sisaWaktu($t["deadline"])];
        }
    }
}

// ===== Kalender mingguan (Senin - Minggu minggu ini) =====
$namaPendek    = ["Sen", "Sel", "Rab", "Kam", "Jum", "Sab", "Min"];
$posisiHariIni = (int) date("N") - 1;   // 0 = Senin
$senin = strtotime("-" . $posisiHariIni . " days", strtotime(date("Y-m-d")));

$halaman = "dashboard";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="app.css">
</head>
<body>

    <?php include "sidebar.php"; ?>

    <main class="konten">

        <!-- Judul halaman: sapaan di kiri, logo di kanan -->
        <div class="judul-halaman">
            <div>
                <h1>Selamat <?php echo $waktu . ", " . e($nama); ?>!</h1>
                <p class="sub">Semoga hari ini berjalan lancar dan tugas-tugasnya selesai.</p>
            </div>
            <img src="logo-icon.png" alt="Logo" class="logo-kanan">
        </div>

        <!-- Notifikasi -->
        <div class="card notif">
            <h3>🔔 Notifikasi</h3>
            <?php
            if (count($notifikasi) == 0) {
                echo "<p class='kosong'>Tidak ada notifikasi. Semua aman.</p>";
            }

            foreach ($notifikasi as $n) {
                echo "<div class='notif-item " . $n["kelas"] . "'>" . e($n["teks"]) . "</div>";
            }
            ?>
        </div>

        <!-- Kotak statistik -->
        <section class="statistik">
            <div class="card s-biru">
                <span class="ikon">📋</span>
                <p>Total Tugas</p>
                <h2><?php echo $total; ?></h2>
            </div>
            <div class="card s-ungu">
                <span class="ikon">⏰</span>
                <p>Belum Selesai</p>
                <h2><?php echo $jumlahBelum; ?></h2>
            </div>
            <div class="card s-hijau">
                <span class="ikon">✅</span>
                <p>Selesai</p>
                <h2><?php echo $jumlahSelesai; ?></h2>
            </div>
            <div class="card s-navy">
                <span class="ikon">📅</span>
                <p>Deadline Terdekat</p>
                <h2>
                    <?php
                    if ($jumlahBelum > 0) {
                        echo formatTanggal($belumSelesai[0]["deadline"]);
                    } else {
                        echo "-";
                    }
                    ?>
                </h2>
            </div>
        </section>

        <section class="grid-bawah">

            <!-- Tabel tugas -->
            <div class="card">
                <div class="judul-card">
                    <h3>☰ Tugas Mendatang</h3>
                    <a href="tugas.php">Lihat Semua ›</a>
                </div>
                <div class="tabel-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Tugas</th>
                                <th>Mata Kuliah</th>
                                <th>Deadline</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($jumlahBelum == 0) {
                                echo "<tr><td colspan='4'>Tidak ada tugas yang belum selesai.</td></tr>";
                            }

                            // Tampilkan maksimal 5 tugas
                            for ($i = 0; $i < $jumlahBelum && $i < 5; $i++) {
                                $t = $belumSelesai[$i];
                                $warna = warnaPrioritas(hitungPrioritas($t["deadline"]));
                            ?>
                            <tr class="baris-<?php echo $warna; ?>">
                                <td><?php echo $i + 1; ?></td>
                                <td><?php echo e($t["nama"]); ?></td>
                                <td><?php echo e($t["matkul"]); ?></td>
                                <td><?php echo formatTanggal($t["deadline"]); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="kolom-kanan">
                <!-- Jadwal hari ini -->
                <div class="card s-ungu-muda">
                    <div class="judul-card">
                        <h3>🗓️ Jadwal Hari Ini</h3>
                        <a href="jadwal.php">Lihat Semua ›</a>
                    </div>
                    <?php
                    $adaJadwal = (count($daftarJadwal) > 0);
                    foreach ($daftarJadwal as $j) {
                    ?>
                    <div class="jadwal">
                        <p class="jam"><?php echo substr($j["mulai"], 0, 5) . " - " . substr($j["selesai"], 0, 5); ?></p>
                        <p class="matkul"><?php echo e($j["matkul"]); ?></p>
                        <p class="ruang"><?php echo e($j["ruang"]); ?></p>
                    </div>
                    <?php
                    }

                    if (!$adaJadwal) {
                        echo "<p class='kosong'>Tidak ada kuliah hari ini.</p>";
                    }
                    ?>
                </div>

                <!-- Kalender mingguan -->
                <div class="card">
                    <h3>📆 Kalender Mingguan</h3>
                    <div class="minggu">
                        <?php
                        for ($i = 0; $i < 7; $i++) {
                            $tanggal = strtotime("+" . $i . " days", $senin);

                            // Cek apakah ada deadline (belum selesai) di tanggal ini
                            $tanda = "";
                            foreach ($belumSelesai as $t) {
                                if (date("Y-m-d", strtotime($t["deadline"])) == date("Y-m-d", $tanggal)) {
                                    $tanda = "<br>•";
                                }
                            }

                            $kelas = "";
                            if ($i == $posisiHariIni) {
                                $kelas = "hari-ini";
                            }

                            echo "<div class='" . $kelas . "'>" . $namaPendek[$i] . "<br><b>" . date("j", $tanggal) . "</b>" . $tanda . "</div>";
                        }
                        ?>
                    </div>
                </div>
            </div>

        </section>
    </main>

</body>
</html>
