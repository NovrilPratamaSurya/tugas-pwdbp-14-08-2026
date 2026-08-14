<?php
session_start();
include "koneksi.php";

$pesan = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");

    if (mysqli_num_rows($query) > 0) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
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
<title>Login Admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box" style="max-width:320px; text-align:center;">
  <h2>Login Admin</h2>
  <form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login" style="width:100%;">Masuk</button>
  </form>
  <p class="pesan"><?php echo $pesan; ?></p>
  <p style="font-size:13px;"><a href="login_user.php">Login sebagai User</a></p>
</div>

</body>
</html>
