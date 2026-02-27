<?php
// ============================================
// index.php - READ (Tampilkan Semua Foto)
// ============================================
require 'connection.php';

$stmt = $pdo->query("SELECT * FROM photos ORDER BY created_at DESC");
$photos = $stmt->fetchAll();

$message = $_GET['message'] ?? '';
$error   = $_GET['error']   ?? '';
?>
<?php require 'header.php'; ?>

<!-- QR Code Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<div class="container">

  <?php if ($message): ?>
    <div class="alert alert-success">✅ <?= htmlspecialchars($message) ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="page-header">
    <div>
      <h1 class="page-title">Galeri <span>Foto</span></h1>
      <p style="color:#666;margin-top:0.25rem;font-size:0.9rem;"><?= count($photos) ?> foto tersimpan</p>
    </div>
    <a href="tambah.php" class="btn btn-primary">📷 Upload Foto Baru</a>
  </div>

  <?php if (empty($photos)): ?>
    <div style="text-align:center;padding:4rem 2rem;color:#555;">
      <div style="font-size:4rem;margin-bottom:1rem;">📭</div>
      <h3 style="color:#777;margin-bottom:0.5rem;">Belum Ada Foto</h3>
      <p style="margin-bottom:1.5rem;">Mulai upload foto pertamamu!</p>
      <a href="tambah.php" class="btn btn-primary">Upload Sekarang</a>
    </div>
  <?php else: ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.5rem;">
      <?php foreach ($photos as $photo): ?>
        <div class="card">
          <!-- Thumbnail -->
          <div style="position:relative;overflow:hidden;height:200px;background:#111;">
            <img
              src="uploads/<?= htmlspecialchars($photo['filename']) ?>"
              alt="<?= htmlspecialchars($photo['title']) ?>"
              style="width:100%;height:100%;object-fit:cover;transition:transform 0.3s;"
              onerror="this.src='https://placehold.co/400x300/1a1a2e/e94560?text=No+Image'"
              onmouseover="this.style.transform='scale(1.05)'"
              onmouseout="this.style.transform='scale(1)'"
            >
          </div>

          <!-- Info -->
          <div style="padding:1rem;">
            <h3 style="font-size:1rem;font-weight:700;color:#fff;margin-bottom:0.4rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
              <?= htmlspecialchars($photo['title']) ?>
            </h3>
            <p style="font-size:0.825rem;color:#666;margin-bottom:0.5rem;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
              <?= htmlspecialchars($photo['caption'] ?: 'Tidak ada caption') ?>
            </p>
            <div style="display:flex;align-items:center;gap:0.5rem;font-size:0.75rem;color:#555;margin-bottom:1rem;">
              <span>👤 <?= htmlspecialchars($photo['uploader_name']) ?></span>
              <span>•</span>
              <span>🕐 <?= date('d/m/Y', strtotime($photo['created_at'])) ?></span>
            </div>

            <!-- Buttons Row 1 -->
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-bottom:0.5rem;">
              <a href="detail.php?id=<?= $photo['id'] ?>" class="btn btn-secondary btn-sm">👁️ Detail</a>
              <a href="edit.php?id=<?= $photo['id'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
              <a href="hapus.php?id=<?= $photo['id'] ?>"
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Yakin ingin menghapus foto ini?')">🗑️ Hapus</a>
            </div>

            <!-- Buttons Row 2 -->
            <div style="display:flex;gap:0.5rem;">
              <a href="uploads/<?= htmlspecialchars($photo['filename']) ?>"
                 download="<?= htmlspecialchars($photo['title']) ?>"
                 class="btn btn-success btn-sm" style="flex:1;justify-content:center;">⬇️ Unduh</a>
              <button class="btn btn-secondary btn-sm" style="flex:1;"
                onclick="showQR('<?= htmlspecialchars($photo['filename']) ?>', '<?= htmlspecialchars($photo['title']) ?>')">
                📱 QR Code
              </button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<!-- QR Modal -->
<div class="modal-overlay" id="qrModal" onclick="closeQR(event)">
  <div class="modal-box">
    <div style="font-size:1.1rem;font-weight:700;color:#fff;margin-bottom:0.25rem;">📱 QR Code Download</div>
    <div style="font-size:0.8rem;color:#666;margin-bottom:1.5rem;" id="qrPhotoTitle">—</div>
    <div id="qrContainer"><div id="qrCode"></div></div>
    <p style="font-size:0.78rem;color:#555;margin:1rem 0;line-height:1.5;">
      Scan QR Code ini dengan kamera HP<br>untuk langsung <strong style="color:#e94560;">download foto</strong>
    </p>
    <div style="display:flex;gap:0.75rem;justify-content:center;">
      <button class="btn btn-success" onclick="downloadQR()">💾 Simpan QR</button>
      <button class="btn btn-secondary" onclick="closeModal()">✕ Tutup</button>
    </div>
  </div>
</div>

<script>
let currentQR = null;
function showQR(filename, title) {
  document.getElementById('qrCode').innerHTML = '';
  document.getElementById('qrPhotoTitle').textContent = title;
  const url = `${window.location.origin}${window.location.pathname.replace('index.php','')}uploads/${filename}`;
  currentQR = new QRCode(document.getElementById('qrCode'), {
    text: url, width:200, height:200,
    colorDark:'#1a1a2e', colorLight:'#ffffff',
    correctLevel: QRCode.CorrectLevel.H
  });
  document.getElementById('qrModal').classList.add('active');
  document.body.style.overflow = 'hidden';
}
function closeQR(e) { if (e.target===document.getElementById('qrModal')) closeModal(); }
function closeModal() { document.getElementById('qrModal').classList.remove('active'); document.body.style.overflow=''; }
function downloadQR() {
  const canvas = document.querySelector('#qrCode canvas');
  if (!canvas) return;
  const a = document.createElement('a');
  a.download = `QR_${document.getElementById('qrPhotoTitle').textContent}.png`;
  a.href = canvas.toDataURL('image/png');
  a.click();
}
document.addEventListener('keydown', e => { if(e.key==='Escape') closeModal(); });
</script>

<?php require 'footer.php'; ?>
