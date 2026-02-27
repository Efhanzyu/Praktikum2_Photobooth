<?php
// ============================================
// hapus.php - DELETE (Hapus Foto)
// ============================================
require 'connection.php';

$id   = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM photos WHERE id = ?");
$stmt->execute([$id]);
$photo = $stmt->fetch();

if (!$photo) {
    header("Location: index.php?error=Foto tidak ditemukan");
    exit;
}

// Hapus file fisik dari server
$filePath = __DIR__ . '/uploads/' . $photo['filename'];
if (file_exists($filePath)) {
    unlink($filePath);
}

// Hapus record dari database
$sql  = "DELETE FROM photos WHERE id = ?";
$stmt = $pdo->prepare($sql);

if ($stmt->execute([$id])) {
    header("Location: index.php?message=Foto berhasil dihapus!");
} else {
    header("Location: index.php?error=Gagal menghapus foto!");
}
exit;
?>
