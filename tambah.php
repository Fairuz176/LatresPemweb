<?php
require_once 'koneksi.php';

// Cek session
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $harga = intval($_POST['harga']);
    $stok = intval($_POST['stok']);
    
    // Validasi input
    if (empty($nama) || $harga <= 0 || $stok < 0) {
        $error = "Semua field harus diisi dengan benar!";
    } elseif (!isset($_FILES['foto']) || $_FILES['foto']['error'] == UPLOAD_ERR_NO_FILE) {
        $error = "Foto kue harus diupload!";
    } else {
        // Proses upload foto
        $foto = $_FILES['foto'];
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($foto['type'], $allowed_types)) {
            $error = "Format file harus JPG, JPEG, PNG, atau GIF!";
        } elseif ($foto['size'] > $max_size) {
            $error = "Ukuran file maksimal 5MB!";
        } else {
            // Buat folder uploads jika belum ada
            if (!file_exists('uploads')) {
                mkdir('uploads', 0777, true);
            }
            
            // Generate nama file unik
            $extension = pathinfo($foto['name'], PATHINFO_EXTENSION);
            $nama_file = uniqid() . '_' . time() . '.' . $extension;
            $target_path = 'uploads/' . $nama_file;
            
            // Upload file
            if (move_uploaded_file($foto['tmp_name'], $target_path)) {
                // Insert ke database
                $stmt = $conn->prepare("INSERT INTO kue (nama, harga, stok, foto) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("siis", $nama, $harga, $stok, $nama_file);
                
                if ($stmt->execute()) {
                    $success = "Kue berhasil ditambahkan!";
                    header("refresh:2;url=index.php");
                } else {
                    $error = "Gagal menyimpan data: " . $conn->error;
                    // Hapus file yang sudah diupload
                    unlink($target_path);
                }
                $stmt->close();
            } else {
                $error = "Gagal mengupload foto!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kue - Toko Roti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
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
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i></i> Tambah Kue Baru</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="bi bi-check-circle-fill"></i> <?= $success ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="foto" class="form-label">Foto Kue </label>
                                <input type="file" class="form-control" id="foto" name="foto" 
                                       accept="image/*" required>
                                <small class="text-muted">Format: JPG, PNG, GIF (Maksimal 5MB)</small>
                            </div>

                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Kue </label>
                                <input type="text" class="form-control" id="nama" name="nama" 
                                       placeholder="Contoh: Kue Lapis" required>
                            </div>

                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga (Rp) </label>
                                <input type="number" class="form-control" id="harga" name="harga" 
                                       placeholder="Contoh: 50000" min="0" required>
                            </div>

                            <div class="mb-3">
                                <label for="stok" class="form-label">Stok </label>
                                <input type="number" class="form-control" id="stok" name="stok" 
                                       placeholder="Contoh: 20" min="0" required>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-save"></i> Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>