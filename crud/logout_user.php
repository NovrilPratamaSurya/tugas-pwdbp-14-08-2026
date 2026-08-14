<?php
session_start();
unset($_SESSION['user_login']);
unset($_SESSION['user_id']);
unset($_SESSION['user_username']);
unset($_SESSION['user_nama']);
session_destroy();
header("Location: login_user.php");
exit;
?>
