<?php
require_once __DIR__ . "/konfigurasi.php";

// Ubah nomor ke format 62...  (081234567890, +62 812-3456-7890, 62812... semuanya jadi 62812...)
function normalisasiNomor($nomor) {
    $nomor = preg_replace("/[^0-9]/", "", $nomor);   // buang spasi, tanda + dan -

    if (substr($nomor, 0, 1) == "0") {
        $nomor = "62" . substr($nomor, 1);
    } elseif (substr($nomor, 0, 1) == "8") {
        $nomor = "62" . $nomor;
    }

    return $nomor;
}

// Kirim pesan WhatsApp lewat API Fonnte
// Hasil: array dengan "ok" (true/false) dan "pesan" (keterangan)
function kirimWA($nomor, $pesan) {
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL            => "https://api.fonnte.com/send",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => array(
            "target"      => $nomor,
            "message"     => $pesan,
            "countryCode" => "62"
        ),
        CURLOPT_HTTPHEADER     => array("Authorization: " . FONNTE_TOKEN)
        // Kalau muncul error "SSL certificate problem", hapus tanda // di baris bawah ini
        // , CURLOPT_SSL_VERIFYPEER => false
    ));

    $hasil = curl_exec($curl);
    $error = curl_error($curl);
    curl_close($curl);

    if ($error != "") {
        return array("ok" => false, "pesan" => $error);
    }

    $data = json_decode($hasil, true);

    if (isset($data["status"]) && $data["status"] == true) {
        return array("ok" => true, "pesan" => "terkirim");
    }

    if (isset($data["reason"])) {
        $alasan = $data["reason"];
    } else {
        $alasan = $hasil;
    }

    return array("ok" => false, "pesan" => $alasan);
}
