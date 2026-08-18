<?php
session_start();
require_once '../config/config.php';

// Hapus semua session
session_unset();
session_destroy();

// Hapus cookie remember me
if (isset($_COOKIE['remember_email'])) {
    setcookie('remember_email', '', time() - 3600, "/");
}

redirect('auth/login.php');
?>
