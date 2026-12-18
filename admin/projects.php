<?php
// Memeriksa hak akses admin
require_once "../includes/auth_admin.php";
require_once "../koneksi.php";

// Fungsi untuk mengamankan output
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// Menambahkan proyek
if (isset($_POST['tambah'])) {
    $nama = trim($_POST['nama_proyek']);
    $deskripsi = trim($_POST['deskripsi']);
    $teknologi = trim($_POST['teknologi']);
    $demo = trim($_POST['link_demo']);
    $github = trim($_POST['link_github']);

    $stmt = mysqli_prepare($conn,
        "INSERT INTO projects
        (nama_proyek, deskripsi, teknologi, link_demo, link_github)
        VALUES (?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param(
        $stmt, "sssss",
        $nama, $deskripsi, $teknologi, $demo, $github
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: projects.php");
    exit;
}

// Mengedit proyek
if (isset($_POST['edit'])) {
    $id = (int) $_POST['id'];
    $nama = trim($_POST['nama_proyek']);
    $deskripsi = trim($_POST['deskripsi']);
    $teknologi = trim($_POST['teknologi']);
    $demo = trim($_POST['link_demo']);
    $github = trim($_POST['link_github']);

    $stmt = mysqli_prepare($conn,
        "UPDATE projects SET
        nama_proyek = ?,
        deskripsi = ?,
        teknologi = ?,
        link_demo = ?,
        link_github = ?
        WHERE id = ?");

    mysqli_stmt_bind_param(
        $stmt, "sssssi",
        $nama, $deskripsi, $teknologi, $demo, $github, $id
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: projects.php");
    exit;
}

// Menghapus proyek
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM projects WHERE id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: projects.php");
    exit;
}

// Mengambil data proyek untuk diedit
$data_edit = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM projects WHERE id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result_edit = mysqli_stmt_get_result($stmt);
    $data_edit = mysqli_fetch_assoc($result_edit);

    mysqli_stmt_close($stmt);
}

// Mengambil seluruh data proyek
$query = mysqli_query($conn,
    "SELECT * FROM projects ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Portfolio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 145px;
            min-height: 100vh;
            background: #212529;
            color: white;
            position: fixed;
            padding: 15px 10px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px 8px;
            font-size: 12px;
            border-radius: 5px;
            margin-bottom: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #343a40;
        }

        .content {
            margin-left: 145px;
            padding: 20px 16px;
        }

        .card {
            border: 1px solid #ddd;
            box-shadow: 0 2px 5px rgba(0,0,0,.06);
        }

        .table th {
            background: #212529;
            color: white;
        }
    </style>
</head>

<body>

<!-- Sidebar Admin -->
<div class="sidebar">
    <h6 class="mb-4">Panel Admin</h6>

    <a href="dashboard.php">⌂ Dashboard</a>
    <a href="services.php">▤ Kelola Layanan</a>
    <a href="skills.php">‹/› Kelola Kemampuan</a>
    <a href="projects.php" class="active">▣ Kelola Portfolio</a>

    <hr>

    <a href="../index.php">◎ Lihat Website</a>
    <a href="../logout.php" class="text-danger">↪ Keluar</a>
</div>

<!-- Konten Utama -->
<div class="content">

    <h4>Kelola Portfolio</h4>
    <p class="text-muted small">
        Halaman untuk mengatur proyek pada website portfolio.
    </p>

    <hr>

    <!-- Form Tambah dan Edit -->
    <div class="card mb-4">
        <div class="card-header">
            <?= $data_edit ? 'Edit Proyek' : 'Tambah Proyek' ?>
        </div>

        <div class="card-body">

            <form method="POST" action="projects.php">

                <?php if ($data_edit): ?>
                    <input type="hidden" name="id"
                           value="<?= e($data_edit['id']) ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Nama Proyek</label>
                    <input type="text" name="nama_proyek"
                           class="form-control" required
                           value="<?= e($data_edit['nama_proyek'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                              rows="3" required><?= e($data_edit['deskripsi'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Teknologi</label>
                    <input type="text" name="teknologi"
                           class="form-control" required
                           placeholder="Contoh: HTML, CSS, JavaScript"
                           value="<?= e($data_edit['teknologi'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Link Demo</label>
                    <input type="url" name="link_demo"
                           class="form-control"
                           placeholder="https://contoh.com"
                           value="<?= e($data_edit['link_demo'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Link GitHub</label>
                    <input type="url" name="link_github"
                           class="form-control"
                           placeholder="https://github.com/username/project"
                           value="<?= e($data_edit['link_github'] ?? '') ?>">
                </div>

                <?php if ($data_edit): ?>
                    <button type="submit" name="edit"
                            class="btn btn-warning">
                        Simpan Perubahan
                    </button>

                    <a href="projects.php" class="btn btn-secondary">
                        Batal
                    </a>
                <?php else: ?>
                    <button type="submit" name="tambah"
                            class="btn btn-primary">
                        Simpan Proyek
                    </button>
                <?php endif; ?>

            </form>
        </div>
    </div>

    <!-- Daftar Proyek -->
    <div class="card">
        <div class="card-header">
            Daftar Portfolio
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Proyek</th>
                        <th>Deskripsi</th>
                        <th>Teknologi</th>
                        <th>Link Demo</th>
                        <th>Link GitHub</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($query && mysqli_num_rows($query) > 0): ?>
                        <?php $no = 1; ?>

                        <?php while ($row = mysqli_fetch_assoc($query)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= e($row['nama_proyek']) ?></td>
                                <td><?= e($row['deskripsi']) ?></td>
                                <td><?= e($row['teknologi']) ?></td>
                                <td>
                                    <?= e($row['link_demo']) ?>
                                </td>
                                <td>
                                    <?= e($row['link_github']) ?>
                                </td>
                                <td>
                                    <a href="projects.php?edit=<?= (int)$row['id'] ?>"
                                       class="btn btn-warning btn-sm mb-1">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="projects.php"
                                          onsubmit="return confirm('Yakin ingin menghapus proyek ini?');">

                                        <input type="hidden" name="id"
                                               value="<?= (int)$row['id'] ?>">

                                        <button type="submit" name="hapus"
                                                class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data proyek.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>