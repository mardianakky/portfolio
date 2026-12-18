<?php
// Memeriksa hak akses admin
require_once "../includes/auth_admin.php";

// Menghubungkan halaman dengan database
require_once "../koneksi.php";

// Menyiapkan pesan
$pesan = "";

// Memproses penambahan atau pengeditan layanan
if (isset($_POST['simpan'])) {

    $aksi = $_POST['aksi'];
    $title = trim($_POST['title']);
    $icon = trim($_POST['icon']);
    $description = trim($_POST['description']);

    if ($aksi === "tambah") {

        // Menambahkan layanan baru
        $query = mysqli_prepare($conn,
            "INSERT INTO services (title, icon, description)
             VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param($query, "sss", $title, $icon, $description);

    } else {

        // Memperbarui layanan
        $id = (int) $_POST['id'];

        $query = mysqli_prepare($conn,
            "UPDATE services
             SET title = ?, icon = ?, description = ?
             WHERE id = ?"
        );

        mysqli_stmt_bind_param($query, "sssi", $title, $icon, $description, $id);
    }

    if (mysqli_stmt_execute($query)) {
        header("Location: services.php?status=berhasil");
        exit;
    } else {
        $pesan = "Data layanan gagal disimpan.";
    }
}

// Memproses penghapusan layanan
if (isset($_POST['hapus'])) {

    $id = (int) $_POST['id'];

    $query = mysqli_prepare($conn,
        "DELETE FROM services WHERE id = ?"
    );

    mysqli_stmt_bind_param($query, "i", $id);

    if (mysqli_stmt_execute($query)) {
        header("Location: services.php?status=hapus");
        exit;
    } else {
        $pesan = "Data layanan gagal dihapus.";
    }
}

// Mengambil data layanan yang akan diedit
$data_edit = null;

if (isset($_GET['edit'])) {

    $id = (int) $_GET['edit'];

    $query_edit = mysqli_prepare($conn,
        "SELECT * FROM services WHERE id = ?"
    );

    mysqli_stmt_bind_param($query_edit, "i", $id);
    mysqli_stmt_execute($query_edit);

    $hasil_edit = mysqli_stmt_get_result($query_edit);
    $data_edit = mysqli_fetch_assoc($hasil_edit);
}

// Mengambil seluruh data layanan
$query_layanan = mysqli_query($conn,
    "SELECT * FROM services ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Layanan</title>

    <!-- Memanggil Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Memanggil Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-light">

<div class="d-flex">

    <!-- Memanggil Sidebar -->
    <?php include "../includes/sidebar.php"; ?>

    <!-- Konten Utama -->
    <main class="p-4 flex-grow-1">

        <h2>Kelola Layanan</h2>
        <p>Halaman untuk mengatur layanan pada website portofolio.</p>

        <hr>

        <!-- Menampilkan Pesan -->
        <?php if (isset($_GET['status'])): ?>
            <div class="alert alert-success">
                <?php if ($_GET['status'] === 'berhasil'): ?>
                    Data layanan berhasil disimpan.
                <?php elseif ($_GET['status'] === 'hapus'): ?>
                    Data layanan berhasil dihapus.
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($pesan !== ""): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <!-- Form Tambah dan Edit -->
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <?= $data_edit ? "Edit Layanan" : "Tambah Layanan" ?>
            </div>

            <div class="card-body">

                <form method="POST" action="services.php">

                    <input type="hidden" name="aksi"
                           value="<?= $data_edit ? 'edit' : 'tambah' ?>">

                    <?php if ($data_edit): ?>
                        <input type="hidden" name="id"
                               value="<?= $data_edit['id'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Nama Layanan</label>
                        <input type="text" name="title"
                               class="form-control"
                               value="<?= htmlspecialchars($data_edit['title'] ?? '') ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ikon Layanan</label>
                        <input type="text" name="icon"
                               class="form-control"
                               placeholder="Contoh: fa-solid fa-code"
                               value="<?= htmlspecialchars($data_edit['icon'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="4"
                                  required><?= htmlspecialchars($data_edit['description'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" name="simpan"
                            class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk me-1"></i>
                        Simpan
                    </button>

                    <?php if ($data_edit): ?>
                        <a href="services.php" class="btn btn-secondary">
                            Batal
                        </a>
                    <?php endif; ?>

                </form>

            </div>
        </div>

        <!-- Tabel Daftar Layanan -->
        <div class="card shadow-sm">

            <div class="card-header">
                Daftar Layanan
            </div>

            <div class="card-body table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">
                        <tr>
                            <th>No.</th>
                            <th>Ikon</th>
                            <th>Nama Layanan</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (mysqli_num_rows($query_layanan) > 0): ?>

                            <?php $no = 1; ?>

                            <?php while ($layanan = mysqli_fetch_assoc($query_layanan)): ?>

                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td>
                                        <i class="<?= htmlspecialchars($layanan['icon']) ?>"></i>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($layanan['title']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($layanan['description']) ?>
                                    </td>

                                    <td>
                                        <a href="services.php?edit=<?= $layanan['id'] ?>"
                                           class="btn btn-warning btn-sm">
                                            <i class="fa-solid fa-pen"></i>
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="services.php"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">

                                            <input type="hidden" name="id"
                                                   value="<?= $layanan['id'] ?>">

                                            <button type="submit" name="hapus"
                                                    class="btn btn-danger btn-sm">
                                                <i class="fa-solid fa-trash"></i>
                                                Hapus
                                            </button>

                                        </form>
                                    </td>
                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="text-center">
                                    Belum ada data layanan.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>
        </div>

    </main>
</div>

</body>
</html>