<?php
// Memeriksa status login pengguna
$sudah_login = isset($_SESSION['id']);
$role = $_SESSION['role'] ?? '';
?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg nav-glass sticky-top">
    <div class="container">

        <!-- Logo Website -->
        <a class="navbar-brand brand-text" href="index.php"
           onclick="showSection('home', event)">
            Bakri
        </a>

        <!-- Tombol Tema dan Login -->
        <div class="d-flex align-items-center gap-2 order-lg-2">

            <!-- Tombol Ganti Tema -->
            <button id="theme-toggle" class="icon-btn"
                    aria-label="Ganti tema">
                <i class="fa-solid fa-moon"></i>
            </button>

            <!-- Tombol Login Admin atau Kelola Website -->
            <?php if ($sudah_login && $role === 'admin'): ?>

                <a class="nav-link d-flex align-items-center"
                   href="admin/dashboard.php">
                    <i class="fa-solid fa-gear me-2"></i>
                    Kelola Website
                </a>

                <a class="nav-link d-flex align-items-center"
                   href="logout.php">
                    <i class="fa-solid fa-right-from-bracket me-2"></i>
                    Keluar
                </a>

            <?php else: ?>

                <a class="nav-link d-flex align-items-center"
                   href="login.php">
                    <i class="fa-solid fa-user-shield me-2"></i>
                    Login Admin
                </a>

            <?php endif; ?>

            <!-- Tombol Menu Mobile -->
            <button class="navbar-toggler icon-btn" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navMenu"
                    aria-controls="navMenu"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi">
                <i class="fa-solid fa-bars"></i>
            </button>

        </div>

        <!-- Menu Navigasi -->
        <div class="collapse navbar-collapse order-lg-1" id="navMenu">

            <ul class="navbar-nav ms-lg-auto gap-lg-1 mt-3 mt-lg-0">

                <li class="nav-item">
                    <a class="nav-link nav-link-spa active" href="#"
                       onclick="showSection('home', event)">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link nav-link-spa" href="#"
                       onclick="showSection('services', event)">
                        Layanan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link nav-link-spa" href="#"
                       onclick="showSection('about', event)">
                        Tentang Saya
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link nav-link-spa" href="#"
                       onclick="showSection('skills', event)">
                        Kemampuan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link nav-link-spa" href="#"
                       onclick="showSection('portfolio', event)">
                        Portfolio
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link nav-link-spa" href="#"
                       onclick="showSection('contact', event)">
                        Kontak
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>