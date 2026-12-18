<?php
// Memulai sesi pengguna
session_start();

// Menghapus seluruh data sesi
$_SESSION = [];

// Menghapus sesi
session_destroy();

// Kembali ke halaman utama
header("Location: index.php");
exit;