<?php
include 'koneksi.php';

$id     = (int) $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$row    = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Edit Pengguna</h2>
    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        Nama: <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required><br>
        Email: <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required><br>
        <input type="submit" value="Update">
    </form>
</body>
</html>