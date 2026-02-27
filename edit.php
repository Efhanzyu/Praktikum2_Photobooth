<?php
// ============================================
// edit.php - UPDATE (Edit Info Foto)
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

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title        = trim($_POST['title']         ?? '');
    $caption      = trim($_POST['caption']       ?? '');
    $uploaderName = trim($_POST['uploader_name'] ?? '');

    if (empty($title)) {
        $error = 'Judul foto wajib diisi!';
    } else {
        $sql  = "UPDATE photos SET title = ?, caption = ?, uploader_name = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$title, $caption, $uploaderName ?: 'Anonim', $id])) {
            header("Location: index.php?message=Foto berhasil diperbarui!");
            exit;
        } else {
            $error = 'Gagal memperbarui data!';
        }
    }
}
?>
<?php require 'header.php'; ?>

<div class="container">
  <div style="max-width:600px;margin:0 auto;">
    <div class="page-header">
      <div>
        <h1 class="page-title">Edit <span>Foto</span></h1>
        <p style="color:#666;margin-top:0.25rem;font-size:0.9rem;">Ubah informasi foto #<?= $photo['id'] ?></p>
      </div>
      <a href="index.php" class="btn btn-secondary">← Kembali</a>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card" style="padding:2rem;">
      <!-- Preview foto -->
      <div style="margin-bottom:1.5rem;border-radius:10px;overflow:hidden;height:200px;background:#111;">
        <img src="uploads/<?= htmlspecialchars($photo['filename']) ?>"
             alt="<?= htmlspecialchars($photo['title']) ?>"
             style="width:100%;height:100%;object-fit:cover;"
             onerror="this.src='https://placehold.co/600x200/1a1a2e/e94560?text=No+Image'">
      </div>

      <div style="background:#111;padding:0.75rem 1rem;border-radius:8px;margin-bottom:1.5rem;font-size:0.82rem;color:#666;">
        ℹ️ File foto tidak bisa diubah. Hapus dan upload ulang jika ingin mengganti foto.
      </div>

      <form action="edit.php?id=<?= $photo['id'] ?>" method="POST">
        <div class="form-group">
          <label class="form-label">Judul Foto *</label>
          <input type="text" name="title" class="form-control"
                 value="<?= htmlspecialchars($photo['title']) ?>" required maxlength="255">
        </div>
        <div class="form-group">
          <label class="form-label">Caption</label>
          <textarea name="caption" class="form-control" rows="4"><?= htmlspecialchars($photo['caption'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Nama Pengunggah</label>
          <input type="text" name="uploader_name" class="form-control"
                 value="<?= htmlspecialchars($photo['uploader_name']) ?>" maxlength="100">
        </div>
        <div style="display:flex;gap:1rem;margin-top:1.5rem;">
          <button type="submit" class="btn btn-warning" style="flex:1;">💾 Simpan Perubahan</button>
          <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require 'footer.php'; ?>
