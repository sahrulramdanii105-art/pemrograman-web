<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Berita</title>
    <!-- Hubungkan file CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Form Berita</h1>

<form action="proses_berita.php" method="post" onsubmit="return validateForm();">
<?php
$jumlahBerita = 3;
for ($i = 1; $i <= $jumlahBerita; $i++) {
    echo "<h3>Berita $i</h3>";
    
    echo "<label for='judul_$i'>Judul Berita:</label>";
    echo "<input type='text' id='judul_$i' name='judul_$i'>";
    echo "<span id='error_judul_$i' class='error'></span>";
    
    echo "<label for='konten_$i'>Isi Berita:</label>";
    echo "<textarea id='konten_$i' name='konten_$i' rows='4'></textarea>";
    echo "<span id='error_konten_$i' class='error'></span>";
}
?>
    <button type="submit">Kirim Berita</button>
</form>

<!-- Hubungkan file JavaScript -->
<script src="validasi.js"></script>
</body>
</html>
