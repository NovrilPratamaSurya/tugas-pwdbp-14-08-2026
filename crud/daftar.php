<?php
session_start();
include "koneksi.php";

$pesan = "";

if (isset($_POST['daftar'])) {
    $username = trim($_POST['username']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($username === "" || $nama_lengkap === "" || $password === "") {
        $pesan = "Semua kolom wajib diisi!";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak cocok!";
    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter!";
    } else {
        $username_esc = mysqli_real_escape_string($koneksi, $username);

        // Cek username sudah dipakai atau belum
        $cek = mysqli_query($koneksi, "SELECT id FROM users WHERE username='$username_esc'");

        if (mysqli_num_rows($cek) > 0) {
            $pesan = "Username sudah digunakan, pilih username lain!";
        } else {
            $nama_esc = mysqli_real_escape_string($koneksi, $nama_lengkap);
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            mysqli_query($koneksi, "INSERT INTO users (username, password, nama_lengkap) VALUES ('$username_esc', '$password_hash', '$nama_esc')");

            $_SESSION['daftar_sukses'] = true;
            header("Location: login_user.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Akun User</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box" style="max-width:320px; text-align:center;">
  <h2>Daftar Akun User</h2>
  <form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="konfirmasi" placeholder="Konfirmasi Password" required>
    <button type="submit" name="daftar" style="width:100%;">Daftar</button>
  </form>
  <p class="pesan"><?php echo $pesan; ?></p>
  <p style="font-size:13px;">Sudah punya akun? <a href="login_user.php">Login di sini</a></p>
</div>

</body>
</html>
