<?php
session_start();
include "koneksi.php";

$pesan = "";

if (isset($_SESSION['daftar_sukses'])) {
    $pesan = "Pendaftaran berhasil! Silakan login.";
    unset($_SESSION['daftar_sukses']);
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    $row = mysqli_fetch_assoc($query);

    if ($row && password_verify($password, $row['password'])) {
        $_SESSION['user_login'] = true;
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_username'] = $row['username'];
        $_SESSION['user_nama'] = $row['nama_lengkap'];
        header("Location: user_dashboard.php");
        exit;
    } else {
        $pesan = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login User</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box" style="max-width:320px; text-align:center;">
  <h2>Login User</h2>
  <form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login" style="width:100%;">Masuk</button>
  </form>
  <p class="pesan"><?php echo $pesan; ?></p>
  <p style="font-size:13px;">Belum punya akun? <a href="daftar.php">Daftar di sini</a></p>
  <p style="font-size:13px;"><a href="login.php">Login sebagai Admin</a></p>
</div>

</body>
</html>
