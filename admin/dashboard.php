<?php
// Memeriksa hak akses admin
require_once "../includes/auth_admin.php";

// Menghubungkan halaman dengan database
require_once "../koneksi.php";

// Menghitung jumlah layanan
$query_layanan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM services");
$data_layanan = mysqli_fetch_assoc($query_layanan);

// Menghitung jumlah kemampuan
$query_kemampuan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM skills");
$data_kemampuan = mysqli_fetch_assoc($query_kemampuan);

// Menghitung jumlah proyek
$query_proyek = mysqli_query($conn, "SELECT COUNT(*) AS total FROM projects");
$data_proyek = mysqli_fetch_assoc($query_proyek);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <!-- Memanggil Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Memanggil Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-light">

<div class="d-flex">

    <!-- Memanggil Sidebar -->
    <?php include "../includes/sidebar.php"; ?>

    <!-- Konten Dashboard -->
    <main class="p-4 flex-grow-1">

        <h2>Dashboard Admin</h2>

        <p>
            Selamat datang,
            <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>.
        </p>

        <hr>

        <!-- Ringkasan Data -->
        <div class="row g-3">

            <div class="col-md-4">
                <div class="card shadow-sm p-3">
                    <h5>Jumlah Layanan</h5>
                    <h2><?= $data_layanan['total'] ?></h2>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm p-3">
                    <h5>Jumlah Kemampuan</h5>
                    <h2><?= $data_kemampuan['total'] ?></h2>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm p-3">
                    <h5>Jumlah Portfolio</h5>
                    <h2><?= $data_proyek['total'] ?></h2>
                </div>
            </div>

        </div>

        <hr class="mt-4">

        <h5>Informasi</h5>
        <p>
            Gunakan menu di sebelah kiri untuk mengelola layanan,
            kemampuan, dan portfolio website.
        </p>

        <a href="../index.php" class="btn btn-primary">
            Lihat Website
        </a>

    </main>
</div>

</body>
</html>