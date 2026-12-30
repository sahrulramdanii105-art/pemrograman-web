<?php
// Fungsi-fungsi yang dipakai di banyak halaman

// Aman menampilkan teks dari pengguna ke HTML
function e($teks) {
    return htmlspecialchars($teks);
}

// Halaman ini hanya boleh dibuka kalau sudah login
function cekLogin() {
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}

// Ubah "2026-10-02 23:59:00" menjadi "2 Okt 2026, 23:59"
function formatTanggal($teks) {
    $bulan = ["", "Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
    $waktu = strtotime($teks);

    return date("j", $waktu) . " " . $bulan[date("n", $waktu)] . " " . date("Y", $waktu) . ", " . date("H:i", $waktu);
}

// Prioritas otomatis dari sisa waktu ke deadline
function hitungPrioritas($deadline) {
    $sisaJam = (strtotime($deadline) - time()) / 3600;

    if ($sisaJam < 0) {
        return "Terlambat";
    } elseif ($sisaJam <= 48) {
        return "Tinggi";     // 2 hari atau kurang
    } elseif ($sisaJam <= 96) {
        return "Sedang";     // lebih dari 2 sampai 4 hari
    } else {
        return "Rendah";     // lebih dari 4 hari
    }
}

// Warna sesuai prioritas
function warnaPrioritas($prioritas) {
    if ($prioritas == "Rendah") {
        return "hijau";
    } elseif ($prioritas == "Sedang") {
        return "kuning";
    } else {
        return "merah";
    }
}

// Tahap pengingat deadline: "6jam", "1hari", "2hari", atau "" kalau belum waktunya
function tahapDeadline($deadline) {
    $sisaJam = (strtotime($deadline) - time()) / 3600;

    if ($sisaJam < 0) {
        return "";
    } elseif ($sisaJam <= 6) {
        return "6jam";
    } elseif ($sisaJam <= 24) {
        return "1hari";
    } elseif ($sisaJam <= 48) {
        return "2hari";
    } else {
        return "";
    }
}

// Teks untuk tiap tahap
function labelTahap($tahap) {
    if ($tahap == "6jam") {
        return "6 jam terakhir";
    } elseif ($tahap == "1hari") {
        return "1 hari lagi";
    } else {
        return "2 hari lagi";
    }
}

// Sisa waktu dalam kalimat, misalnya "1 hari 5 jam lagi"
function sisaWaktu($deadline) {
    $menit = (int) floor((strtotime($deadline) - time()) / 60);

    if ($menit < 0) {
        return "sudah lewat";
    }
    if ($menit < 60) {
        return $menit . " menit lagi";
    }

    $jam = (int) floor($menit / 60);
    if ($jam < 24) {
        return $jam . " jam lagi";
    }

    $hari = (int) floor($jam / 24);
    $sisaJam = $jam % 24;
    return $hari . " hari " . $sisaJam . " jam lagi";
}
