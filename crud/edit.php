<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id = (int) $_GET['id'];

// Proses update
if (isset($_POST['update'])) {
    $nisn = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);

    mysqli_query($koneksi, "UPDATE siswa SET nisn='$nisn', nama='$nama', kelas='$kelas' WHERE id=$id");
    header("Location: dashboard.php");
    exit;
}

$row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM siswa WHERE id=$id"));

if (!$row) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Siswa</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box" style="max-width:400px;">
  <h2>Edit Data Siswa</h2>
  <form method="POST">
    <input type="text" name="nisn" value="<?php echo $row['nisn']; ?>" required>
    <input type="text" name="nama" value="<?php echo $row['nama']; ?>" required>
    <input type="text" name="kelas" value="<?php echo $row['kelas']; ?>" required>
    <button type="submit" name="update" style="width:100%;">Update</button>
  </form>
  <p><a href="dashboard.php" class="btn" style="margin-top:10px;">Batal</a></p>
</div>

</body>
</html>
