<?php
// Dipanggil dengan include di setiap halaman.
// Variabel $halaman menentukan menu mana yang berwarna biru.
?>
<aside class="sidebar">
    <div class="logo">📅 Pengingat Tugas dan Jadwal Kuliah</div>
    <nav>
        <a href="dashboard.php" class="<?php if ($halaman == "dashboard") echo "aktif"; ?>">🏠 Dashboard</a>
        <a href="tugas.php" class="<?php if ($halaman == "tugas") echo "aktif"; ?>">📋 Daftar Tugas</a>
        <a href="jadwal.php" class="<?php if ($halaman == "jadwal") echo "aktif"; ?>">🗓️ Jadwal Kuliah</a>
        <a href="kalender.php" class="<?php if ($halaman == "kalender") echo "aktif"; ?>">📆 Kalender</a>
        <a href="logout.php">🚪 Logout</a>
    </nav>
</aside>
