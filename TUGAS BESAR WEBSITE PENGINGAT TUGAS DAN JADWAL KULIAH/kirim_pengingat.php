<?php
// File ini dijalankan otomatis oleh Windows Task Scheduler (misalnya tiap 30 menit).
// Tugasnya: kirim jadwal kuliah hari ini dan pengingat deadline lewat WhatsApp.

require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";
require __DIR__ . "/konfigurasi.php";
require __DIR__ . "/wa.php";

// Kalau dibuka lewat browser, wajib memakai kunci di alamatnya
if (php_sapi_name() != "cli") {
    if (!isset($_GET["kunci"]) || $_GET["kunci"] != KUNCI_CRON) {
        die("Akses ditolak.");
    }
    header("Content-Type: text/plain; charset=utf-8");
}

// ===== Fungsi untuk mengecek dan mencatat pesan yang sudah terkirim =====
function sudahKirimJadwal($conn, $user_id, $tanggal) {
    $stmt = mysqli_prepare($conn, "SELECT id FROM notifikasi_log WHERE user_id = ? AND jenis = 'jadwal' AND tanggal = ?");
    mysqli_stmt_bind_param($stmt, "is", $user_id, $tanggal);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    return mysqli_stmt_num_rows($stmt) > 0;
}

function sudahKirimDeadline($conn, $tugas_id, $jenis) {
    $stmt = mysqli_prepare($conn, "SELECT id FROM notifikasi_log WHERE tugas_id = ? AND jenis = ?");
    mysqli_stmt_bind_param($stmt, "is", $tugas_id, $jenis);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    return mysqli_stmt_num_rows($stmt) > 0;
}

function catatLog($conn, $user_id, $tugas_id, $jenis) {
    $tanggal = date("Y-m-d");
    $waktu   = date("Y-m-d H:i:s");

    $stmt = mysqli_prepare($conn, "INSERT INTO notifikasi_log (user_id, tugas_id, jenis, tanggal, dikirim_pada) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iisss", $user_id, $tugas_id, $jenis, $tanggal, $waktu);
    mysqli_stmt_execute($stmt);
}

$sekarang = date("Y-m-d H:i:s");
$jumlahKirim = 0;

echo "Pengingat dijalankan pada " . $sekarang . "\n\n";


// =====================================================
// BAGIAN 1: Jadwal kuliah hari ini (dikirim sekali sehari)
// =====================================================
$namaHari       = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
$hariIni        = $namaHari[date("w")];
$tanggalHariIni = date("Y-m-d");

if ((int) date("G") >= JAM_JADWAL) {

    $daftarUser = mysqli_query($conn, "SELECT id, nama, no_wa FROM users WHERE no_wa != ''");

    while ($u = mysqli_fetch_assoc($daftarUser)) {

        // Sudah dikirim hari ini? lewati
        if (sudahKirimJadwal($conn, $u["id"], $tanggalHariIni)) {
            continue;
        }

        // Ambil kuliah hari ini yang belum selesai (jam selesainya belum lewat)
        $jamSekarang = date("H:i:s");
        $stmt = mysqli_prepare($conn, "SELECT * FROM jadwal WHERE user_id = ? AND hari = ? AND selesai > ? ORDER BY mulai ASC");
        mysqli_stmt_bind_param($stmt, "iss", $u["id"], $hariIni, $jamSekarang);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);

        $daftarKuliah = [];
        while ($j = mysqli_fetch_assoc($hasil)) {
            $daftarKuliah[] = $j;
        }

        // Tidak ada kuliah, tidak perlu kirim pesan
        if (count($daftarKuliah) == 0) {
            continue;
        }

        // Susun pesan
        $pesan = "*Jadwal kuliah hari ini* (" . $hariIni . ")\n\n";
        $no = 1;
        foreach ($daftarKuliah as $j) {
            $pesan .= $no . ". " . substr($j["mulai"], 0, 5) . " - " . substr($j["selesai"], 0, 5)
                    . "  " . $j["matkul"] . " (" . $j["ruang"] . ")\n";
            $no++;
        }
        $pesan .= "\nSemangat kuliahnya, " . $u["nama"] . "!";

        $kirim = kirimWA($u["no_wa"], $pesan);

        if ($kirim["ok"]) {
            catatLog($conn, $u["id"], null, "jadwal");
            echo "[OK]    Jadwal hari ini dikirim ke " . $u["nama"] . "\n";
            $jumlahKirim++;
            sleep(2);
        } else {
            echo "[GAGAL] Jadwal untuk " . $u["nama"] . ": " . $kirim["pesan"] . "\n";
        }
    }
}


// =====================================================
// BAGIAN 2: Pengingat deadline (2 hari, 1 hari, 6 jam terakhir)
// =====================================================
$stmt = mysqli_prepare($conn,
    "SELECT t.id, t.user_id, t.nama, t.matkul, t.deadline, u.nama AS nama_user, u.no_wa
     FROM tugas t
     JOIN users u ON u.id = t.user_id
     WHERE t.selesai = 0 AND u.no_wa != '' AND t.deadline > ?");
mysqli_stmt_bind_param($stmt, "s", $sekarang);
mysqli_stmt_execute($stmt);
$daftarTugas = mysqli_stmt_get_result($stmt);

while ($t = mysqli_fetch_assoc($daftarTugas)) {

    // Tahap saat ini: "6jam", "1hari", "2hari", atau "" (belum waktunya)
    $tahap = tahapDeadline($t["deadline"]);

    if ($tahap == "") {
        continue;
    }

    // Tahap ini sudah pernah dikirim? lewati
    if (sudahKirimDeadline($conn, $t["id"], $tahap)) {
        continue;
    }

    // Susun pesan
    $pesan = "*Pengingat tugas* (" . labelTahap($tahap) . ")\n\n"
           . "Tugas: " . $t["nama"] . "\n"
           . "Mata kuliah: " . $t["matkul"] . "\n"
           . "Deadline: " . formatTanggal($t["deadline"]) . "\n"
           . "Sisa waktu: " . sisaWaktu($t["deadline"]) . "\n\n"
           . "Jangan lupa dikerjakan ya, " . $t["nama_user"] . "!";

    $kirim = kirimWA($t["no_wa"], $pesan);

    if ($kirim["ok"]) {
        catatLog($conn, $t["user_id"], $t["id"], $tahap);
        echo "[OK]    " . $t["nama"] . " (" . $tahap . ") dikirim ke " . $t["nama_user"] . "\n";
        $jumlahKirim++;
        sleep(2);
    } else {
        echo "[GAGAL] " . $t["nama"] . ": " . $kirim["pesan"] . "\n";
    }
}

echo "\nSelesai. Pesan terkirim: " . $jumlahKirim . "\n";
