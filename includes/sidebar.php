<?php
// Memulai sesi jika belum berjalan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memeriksa apakah pengguna sudah login dan memiliki hak akses admin
if (!isset($_SESSION['id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<!-- Menu samping khusus admin -->
<aside class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">

    <!-- Judul menu -->
    <h4 class="mb-4">Panel Admin</h4>

    <!-- Daftar menu admin -->
    <ul class="nav flex-column gap-2">

        <li class="nav-item">
            <a href="dashboard.php" class="nav-link text-white">
                <i class="fas fa-home me-2"></i> Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a href="services.php" class="nav-link text-white">
                <i class="fas fa-concierge-bell me-2"></i> Kelola Layanan
            </a>
        </li>

        <li class="nav-item">
            <a href="skills.php" class="nav-link text-white">
                <i class="fas fa-code me-2"></i> Kelola Kemampuan
            </a>
        </li>

        <li class="nav-item">
            <a href="projects.php" class="nav-link text-white">
                <i class="fas fa-folder me-2"></i> Kelola Portfolio
            </a>
        </li>

        <hr>

        <li class="nav-item">
            <a href="../index.php" class="nav-link text-white">
                <i class="fas fa-globe me-2"></i> Lihat Website
            </a>
        </li>

        <li class="nav-item">
            <a href="../logout.php" class="nav-link text-danger">
                <i class="fas fa-sign-out-alt me-2"></i> Keluar
            </a>
        </li>

    </ul>
</aside>