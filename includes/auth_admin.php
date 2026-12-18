<?php
// Memulai sesi pengguna
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memeriksa apakah pengguna sudah login
if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}

// Memeriksa hak akses admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}
?>