<?php
require_once 'koneksi.php';

// Cek session, jika tidak ada redirect ke login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ambil data kue dari database
$query = "SELECT * FROM kue ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Toko Kue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .cake-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        .card {
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-shop"></i> Toko Roti
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text text-white me-3">
                    <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['username']) ?>
                </span>
                <a href="keluar.php" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-cake2"></i> Katalog Kue</h2>
            <a href="tambah.php" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Tambah Kue
            </a>
        </div>

        <?php if (mysqli_num_rows($result) == 0): ?>
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle"></i> Belum ada data kue. Silakan tambah kue baru.
            </div>
        <?php else: ?>
            <div class="row">
                <?php while ($kue = mysqli_fetch_assoc($result)): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="uploads/<?= htmlspecialchars($kue['foto']) ?>" 
                                 class="card-img-top cake-img" 
                                 alt="<?= htmlspecialchars($kue['nama']) ?>"
                                 onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($kue['nama']) ?></h5>
                                <p class="card-text">
                                    <strong>Harga:</strong> Rp <?= number_format($kue['harga'], 0, ',', '.') ?><br>
                                    <strong>Stok:</strong> <?= $kue['stok'] ?> pcs
                                </p>
                            </div>
                            <div class="card-footer bg-white border-0">
                                <div class="d-grid gap-2">
                                    <a href="edit.php?id=<?= $kue['id'] ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="hapus.php?id=<?= $kue['id'] ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus kue <?= htmlspecialchars($kue['nama']) ?>?')">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>