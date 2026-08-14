<?php
session_start();
include "koneksi.php";

// Cek login user (terpisah dari login admin)
if (!isset($_SESSION['user_login'])) {
    header("Location: login_user.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Siswa - User</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box">
  <div class="header">
    <h2>Data Siswa (Halo, <?php echo htmlspecialchars($_SESSION['user_nama']); ?>)</h2>
    <a href="logout_user.php" class="btn">Logout</a>
  </div>

  <table>
    <tr>
      <th>NISN</th>
      <th>Nama</th>
      <th>Kelas</th>
    </tr>
    <?php if (mysqli_num_rows($data) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($data)): ?>
      <tr>
        <td><?php echo htmlspecialchars($row['nisn']); ?></td>
        <td><?php echo htmlspecialchars($row['nama']); ?></td>
        <td><?php echo htmlspecialchars($row['kelas']); ?></td>
      </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="3" style="text-align:center;">Belum ada data siswa</td></tr>
    <?php endif; ?>
  </table>
</div>

</body>
</html>
