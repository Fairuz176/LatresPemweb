<?php
require_once 'koneksi.php';

// Cek session
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Cek apakah ada ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$error = '';
$success = '';

// Ambil data kue berdasarkan ID
$stmt = $conn->prepare("SELECT * FROM kue WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: index.php");
    exit();
}

$kue = $result->fetch_assoc();
$stmt->close();

// Proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $harga = intval($_POST['harga']);
    $stok = intval($_POST['stok']);
    
    if (empty($nama) || $harga <= 0 || $stok < 0) {
        $error = "Semua field harus diisi dengan benar!";
    } else {
        $nama_file = $kue['foto']; // Default: pakai foto lama
        
        // Jika ada upload foto baru
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] != UPLOAD_ERR_NO_FILE) {
            $foto = $_FILES['foto'];
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $max_size = 5 * 1024 * 1024; // 5MB
            
            if (!in_array($foto['type'], $allowed_types)) {
                $error = "Format file harus JPG, JPEG, PNG, atau GIF!";
            } elseif ($foto['size'] > $max_size) {
                $error = "Ukuran file maksimal 5MB!";
            } else {
                // Generate nama file unik
                $extension = pathinfo($foto['name'], PATHINFO_EXTENSION);
                $nama_file_baru = uniqid() . '_' . time() . '.' . $extension;
                $target_path = 'uploads/' . $nama_file_baru;
                
                // Upload file baru
                if (move_uploaded_file($foto['tmp_name'], $target_path)) {
                    // Hapus foto lama
                    if (file_exists('uploads/' . $kue['foto'])) {
                        unlink('uploads/' . $kue['foto']);
                    }
                    $nama_file = $nama_file_baru;
                } else {
                    $error = "Gagal mengupload foto!";
                }
            }
        }
        
        // Update database jika tidak ada error
        if (empty($error)) {
            $stmt = $conn->prepare("UPDATE kue SET nama = ?, harga = ?, stok = ?, foto = ? WHERE id = ?");
            $stmt->bind_param("siisi", $nama, $harga, $stok, $nama_file, $id);
            
            if ($stmt->execute()) {
                $success = "Kue berhasil diupdate!";
                header("refresh:2;url=index.php");
            } else {
                $error = "Gagal mengupdate data: " . $conn->error;
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kue - Toko Roti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .preview-img {
            max-width: 300px;
            height: auto;
            border-radius: 8px;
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
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0"><i class="bi bi-pencil"></i> Edit Kue</h4>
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
                                <label class="form-label">Foto Saat Ini</label>
                                <div>
                                    <img src="uploads/<?= htmlspecialchars($kue['foto']) ?>" 
                                         class="preview-img img-thumbnail" 
                                         alt="<?= htmlspecialchars($kue['nama']) ?>"
                                         onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="foto" class="form-label">Ganti Foto (Opsional)</label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                <small class="text-muted">Kosongkan jika tidak ingin mengganti foto</small>
                            </div>

                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Kue</label>
                                <input type="text" class="form-control" id="nama" name="nama" 
                                       value="<?= htmlspecialchars($kue['nama']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga (Rp)</label>
                                <input type="number" class="form-control" id="harga" name="harga" 
                                       value="<?= $kue['harga'] ?>" min="0" required>
                            </div>

                            <div class="mb-3">
                                <label for="stok" class="form-label">Stok</label>
                                <input type="number" class="form-control" id="stok" name="stok" 
                                       value="<?= $kue['stok'] ?>" min="0" required>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-save"></i> Update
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