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

// Ambil data kue untuk mendapatkan nama file foto
$stmt = $conn->prepare("SELECT foto FROM kue WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $kue = $result->fetch_assoc();
    
    // Hapus dari database
    $stmt = $conn->prepare("DELETE FROM kue WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // Hapus file foto dari folder uploads
        $file_path = 'uploads/' . $kue['foto'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
        
        $_SESSION['success_message'] = "Kue berhasil dihapus!";
    } else {
        $_SESSION['error_message'] = "Gagal menghapus kue!";
    }
    
    $stmt->close();
}

// Redirect ke dashboard
header("Location: index.php");
exit();
?>