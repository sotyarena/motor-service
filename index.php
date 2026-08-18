<?php
session_start();
require_once 'config/config.php';

// Jika sudah login, redirect ke dashboard
if (isLoggedIn()) {
    redirect('dashboard.php');
}

// Jika belum login, redirect ke halaman login
redirect('auth/login.php');
?>
