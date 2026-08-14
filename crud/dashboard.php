<?php
session_start();
include "koneksi.php";

// Cek login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Tambah data siswa
if (isset($_POST['tambah'])) {
    $nisn = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);

    mysqli_query($koneksi, "INSERT INTO siswa (nisn, nama, kelas) VALUES ('$nisn', '$nama', '$kelas')");
    header("Location: dashboard.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Siswa</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box">
  <div class="header">
    <h2>Data Siswa</h2>
    <a href="logout.php" class="btn">Logout</a>
  </div>

  <form method="POST" class="form-inline">
    <input type="text" name="nisn" placeholder="NISN" required>
    <input type="text" name="nama" placeholder="Nama Siswa" required>
    <input type="text" name="kelas" placeholder="Kelas" required>
    <button type="submit" name="tambah">Tambah</button>
  </form>

  <table>
    <tr>
      <th>NISN</th>
      <th>Nama</th>
      <th>Kelas</th>
      <th>Aksi</th>
    </tr>
    <?php if (mysqli_num_rows($data) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($data)): ?>
      <tr>
        <td><?php echo $row['nisn']; ?></td>
        <td><?php echo $row['nama']; ?></td>
        <td><?php echo $row['kelas']; ?></td>
        <td>
          <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn">Edit</a>
          <a href="hapus.php?id=<?php echo $row['id']; ?>" class="btn" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="4" style="text-align:center;">Belum ada data siswa</td></tr>
    <?php endif; ?>
  </table>
</div>

</body>
</html>
