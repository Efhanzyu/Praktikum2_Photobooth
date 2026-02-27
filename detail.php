<?php
// ============================================
// detail.php - READ (Detail Satu Foto)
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
?>
<?php require 'header.php'; ?>

<div class="container">
  <div style="max-width:800px;margin:0 auto;">
    <div class="page-header">
      <h1 class="page-title">Detail <span>Foto</span></h1>
      <a href="index.php" class="btn btn-secondary">← Kembali ke Galeri</a>
    </div>

    <div class="card">
      <div style="background:#000;max-height:500px;overflow:hidden;display:flex;align-items:center;justify-content:center;">
        <img src="uploads/<?= htmlspecialchars($photo['filename']) ?>"
             alt="<?= htmlspecialchars($photo['title']) ?>"
             style="max-width:100%;max-height:500px;object-fit:contain;"
             onerror="this.src='https://placehold.co/800x500/1a1a2e/e94560?text=No+Image'">
      </div>

      <div style="padding:2rem;">
        <h2 style="font-size:1.5rem;font-weight:800;color:#fff;margin-bottom:0.75rem;"><?= htmlspecialchars($photo['title']) ?></h2>

        <?php if ($photo['caption']): ?>
          <p style="color:#aaa;font-size:0.95rem;line-height:1.7;margin-bottom:1.5rem;padding:1rem;background:#111;border-radius:8px;border-left:3px solid #e94560;">
            <?= htmlspecialchars($photo['caption']) ?>
          </p>
        <?php endif; ?>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:2rem;">
          <div style="background:#111;padding:1rem;border-radius:8px;">
            <p style="color:#555;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.5px;">Pengunggah</p>
            <p style="color:#e0e0e0;font-weight:600;margin-top:0.25rem;">👤 <?= htmlspecialchars($photo['uploader_name']) ?></p>
          </div>
          <div style="background:#111;padding:1rem;border-radius:8px;">
            <p style="color:#555;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.5px;">Tanggal Upload</p>
            <p style="color:#e0e0e0;font-weight:600;margin-top:0.25rem;">🗓️ <?= date('d F Y', strtotime($photo['created_at'])) ?></p>
          </div>
          <div style="background:#111;padding:1rem;border-radius:8px;">
            <p style="color:#555;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.5px;">Ukuran File</p>
            <p style="color:#e0e0e0;font-weight:600;margin-top:0.25rem;">💾 <?= $photo['file_size'] ? round($photo['file_size']/1024, 1).' KB' : '-' ?></p>
          </div>
          <div style="background:#111;padding:1rem;border-radius:8px;">
            <p style="color:#555;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.5px;">Nama File</p>
            <p style="color:#e0e0e0;font-weight:600;margin-top:0.25rem;font-size:0.85rem;word-break:break-all;">📄 <?= htmlspecialchars($photo['original_name'] ?: $photo['filename']) ?></p>
          </div>
        </div>

        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
          <a href="edit.php?id=<?= $photo['id'] ?>" class="btn btn-warning">✏️ Edit Foto</a>
          <a href="uploads/<?= htmlspecialchars($photo['filename']) ?>" download="<?= htmlspecialchars($photo['title']) ?>" class="btn btn-success">⬇️ Unduh Foto</a>
          <a href="hapus.php?id=<?= $photo['id'] ?>" class="btn btn-danger"
             onclick="return confirm('Yakin ingin menghapus foto ini?')">🗑️ Hapus Foto</a>
          <a href="index.php" class="btn btn-secondary">← Kembali</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require 'footer.php'; ?>
