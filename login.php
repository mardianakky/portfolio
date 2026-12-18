<?php
// Memulai sesi pengguna
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Menghubungkan halaman dengan database
require_once "koneksi.php";

// Jika admin sudah login, arahkan ke dashboard
if (isset($_SESSION['id']) && ($_SESSION['role'] ?? '') === 'admin') {
    header("Location: admin/dashboard.php");
    exit;
}

// Menyiapkan pesan
$pesan = "";

// Memproses login admin
if (isset($_POST['login'])) {

    // Mengambil data dari formulir
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Mencari akun berdasarkan email
    $query = mysqli_prepare($conn,
        "SELECT * FROM users WHERE email = ? LIMIT 1"
    );

    mysqli_stmt_bind_param($query, "s", $email);
    mysqli_stmt_execute($query);

    $hasil = mysqli_stmt_get_result($query);
    $user = mysqli_fetch_assoc($hasil);

    // Memeriksa email, password, dan hak akses admin
    if (
        $user &&
        $password === $user['password'] &&
        $user['role'] === 'admin'
    ) {

        // Memperbarui sesi setelah login
        session_regenerate_id(true);

        // Menyimpan data admin ke sesi
        $_SESSION['id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        // Mengarahkan admin ke dashboard
        header("Location: admin/dashboard.php");
        exit;

    } else {
        $pesan = "Email atau password salah, atau akun tidak memiliki akses admin.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow p-4">

                <h3 class="text-center mb-2">Login Admin</h3>
                <p class="text-center text-muted mb-4">
                    Masuk untuk mengelola website portofolio.
                </p>

                <?php if ($pesan != ""): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($pesan) ?>
                    </div>
                <?php endif; ?>

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Email Admin</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Masukkan email admin"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required
                        >
                    </div>

                    <button
                        type="submit"
                        name="login"
                        class="btn btn-primary w-100"
                    >
                        Login
                    </button>

                </form>

                <p class="text-center mt-3 mb-0">
                    <a href="index.php">Kembali ke Portofolio</a>
                </p>

            </div>

        </div>
    </div>
</div>

</body>
</html>