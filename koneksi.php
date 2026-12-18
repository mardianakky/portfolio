<?php
    $hostname = "localhost:3306";
    $username = "root";
    $password = "";
    $nama_database = "portfolio";

    $conn = mysqli_connect($hostname, $username, $password, $nama_database);

    if (!$conn) {
        die("Koneksi database gagal: " . mysqli_connect_error());
    }

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
?>