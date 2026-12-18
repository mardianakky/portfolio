<?php
// Memeriksa hak akses admin
require_once "../includes/auth_admin.php";
require_once "../koneksi.php";

// Menyiapkan variabel
$pesan = "";
$mode_edit = false;
$data_edit = [
    "id" => "",
    "nama_skill" => "",
    "kategori" => "",
    "persentase" => ""
];

// Memproses tambah dan edit kemampuan
if (isset($_POST["simpan"])) {
    $id = (int) ($_POST["id"] ?? 0);
    $nama_skill = trim($_POST["nama_skill"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $persentase = (int) ($_POST["persentase"] ?? 0);

    if ($nama_skill === "" || $kategori === "" || $persentase < 0 || $persentase > 100) {
        $pesan = "Data tidak valid. Persentase harus 0 sampai 100.";
    } elseif ($id > 0) {
        // Memperbarui kemampuan
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE skills SET nama_skill = ?, kategori = ?, persentase = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssii",
            $nama_skill,
            $kategori,
            $persentase,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: skills.php?status=edit");
            exit;
        }

        $pesan = "Gagal memperbarui kemampuan.";
    } else {
        // Menambahkan kemampuan baru
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO skills (nama_skill, kategori, persentase) VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssi",
            $nama_skill,
            $kategori,
            $persentase
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: skills.php?status=tambah");
            exit;
        }

        $pesan = "Gagal menambahkan kemampuan.";
    }
}

// Memproses hapus kemampuan
if (isset($_POST["hapus"])) {
    $id = (int) $_POST["hapus"];

    $stmt = mysqli_prepare($conn, "DELETE FROM skills WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: skills.php?status=hapus");
        exit;
    }

    $pesan = "Gagal menghapus kemampuan.";
}

// Mengambil data untuk diedit
if (isset($_GET["edit"])) {
    $id = (int) $_GET["edit"];

    $stmt = mysqli_prepare($conn, "SELECT * FROM skills WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result_edit = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result_edit)) {
        $data_edit = $row;
        $mode_edit = true;
    }
}

// Mengambil seluruh data kemampuan
$query = mysqli_query($conn, "SELECT * FROM skills ORDER BY id DESC");

// Pesan berhasil
if (isset($_GET["status"])) {
    $status = $_GET["status"];

    if ($status === "tambah") {
        $pesan = "Kemampuan berhasil ditambahkan.";
    } elseif ($status === "edit") {
        $pesan = "Kemampuan berhasil diperbarui.";
    } elseif ($status === "hapus") {
        $pesan = "Kemampuan berhasil dihapus.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kemampuan | Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Kelola Kemampuan</h2>
            <p class="text-muted mb-0">Atur daftar kemampuan yang ditampilkan di website.</p>
        </div>

        <a href="dashboard.php" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Dashboard
        </a>
    </div>

    <?php if ($pesan !== ""): ?>
        <div class="alert alert-info alert-dismissible fade show">
            <?= htmlspecialchars($pesan) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Form tambah dan edit -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">
                <?= $mode_edit ? "Edit Kemampuan" : "Tambah Kemampuan" ?>
            </h5>
        </div>

        <div class="card-body">
            <form method="POST" action="skills.php">
                <input type="hidden" name="id"
                    value="<?= htmlspecialchars((string) $data_edit["id"]) ?>">

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Nama Kemampuan</label>
                        <input type="text" name="nama_skill"
                            class="form-control"
                            placeholder="Contoh: HTML"
                            value="<?= htmlspecialchars($data_edit["nama_skill"]) ?>"
                            required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori"
                            class="form-control"
                            placeholder="Contoh: Web Development"
                            value="<?= htmlspecialchars($data_edit["kategori"]) ?>"
                            required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Persentase (0–100)</label>
                        <input type="number" name="persentase"
                            class="form-control"
                            min="0" max="100"
                            value="<?= htmlspecialchars((string) $data_edit["persentase"]) ?>"
                            required>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" name="simpan" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk me-2"></i>
                        <?= $mode_edit ? "Simpan Perubahan" : "Tambah Kemampuan" ?>
                    </button>

                    <?php if ($mode_edit): ?>
                        <a href="skills.php" class="btn btn-secondary">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel data kemampuan -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Daftar Kemampuan</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Kemampuan</th>
                            <th>Kategori</th>
                            <th>Persentase</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($query && mysqli_num_rows($query) > 0): ?>
                            <?php $no = 1; ?>
                            <?php while ($row = mysqli_fetch_assoc($query)): ?>
                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td>
                                        <?= htmlspecialchars($row["nama_skill"]) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row["kategori"]) ?>
                                    </td>

                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar"
                                                role="progressbar"
                                                style="width: <?= (int) $row["persentase"] ?>%">
                                                <?= (int) $row["persentase"] ?>%
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <a href="skills.php?edit=<?= (int) $row["id"] ?>"
                                            class="btn btn-warning btn-sm">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <form method="POST" action="skills.php"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus kemampuan ini?')">

                                            <button type="submit" name="hapus"
                                                value="<?= (int) $row["id"] ?>"
                                                class="btn btn-danger btn-sm">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    Belum ada data kemampuan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>