<?php
// ============================================
// tambah.php - CREATE (Upload & Kamera)
// ============================================
require 'connection.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = $_POST['mode'] ?? 'upload';

    if ($mode === 'camera') {
        // ---- Simpan foto dari kamera (Base64) ----
        $imageData    = $_POST['imageData']     ?? '';
        $title        = trim($_POST['title']    ?? '');
        $caption      = trim($_POST['caption']  ?? '');
        $uploaderName = trim($_POST['uploader_name'] ?? 'Anonim');

        if (empty($imageData) || !str_starts_with($imageData, 'data:image')) {
            $error = 'Tidak ada foto dari kamera!';
        } elseif (empty($title)) {
            $error = 'Judul foto wajib diisi!';
        } else {
            $base64   = preg_replace('/^data:image\/\w+;base64,/', '', $imageData);
            $buffer   = base64_decode($base64);
            $filename = 'cam_' . time() . '_' . rand(1000,9999) . '.jpg';
            $savePath = __DIR__ . '/uploads/' . $filename;

            if (!is_dir(__DIR__ . '/uploads')) mkdir(__DIR__ . '/uploads', 0755, true);
            file_put_contents($savePath, $buffer);

            $fileSize = strlen($buffer);
            $sql  = "INSERT INTO photos (title, caption, filename, original_name, file_size, uploader_name) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([$title, $caption, $filename, 'camera_capture.jpg', $fileSize, $uploaderName ?: 'Anonim'])) {
                header("Location: index.php?message=Foto kamera berhasil disimpan!");
                exit;
            }
        }

    } else {
        // ---- Upload file biasa ----
        $title        = trim($_POST['title']   ?? '');
        $caption      = trim($_POST['caption'] ?? '');
        $uploaderName = trim($_POST['uploader_name'] ?? 'Anonim');

        if (empty($title)) {
            $error = 'Judul foto wajib diisi!';
        } elseif (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            $error = 'Pilih file foto terlebih dahulu!';
        } else {
            $file      = $_FILES['photo'];
            $allowed   = ['image/jpeg','image/jpg','image/png','image/gif','image/webp'];
            $maxSize   = 5 * 1024 * 1024;

            if (!in_array($file['type'], $allowed)) {
                $error = 'Hanya file gambar yang diperbolehkan (JPG, PNG, GIF, WEBP)!';
            } elseif ($file['size'] > $maxSize) {
                $error = 'Ukuran file maksimal 5MB!';
            } else {
                $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = time() . '_' . rand(1000,9999) . '.' . $ext;
                $savePath = __DIR__ . '/uploads/' . $filename;

                if (!is_dir(__DIR__ . '/uploads')) mkdir(__DIR__ . '/uploads', 0755, true);

                if (move_uploaded_file($file['tmp_name'], $savePath)) {
                    $sql  = "INSERT INTO photos (title, caption, filename, original_name, file_size, uploader_name) VALUES (?, ?, ?, ?, ?, ?)";
                    $stmt = $pdo->prepare($sql);
                    if ($stmt->execute([$title, $caption, $filename, $file['name'], $file['size'], $uploaderName ?: 'Anonim'])) {
                        header("Location: index.php?message=Foto berhasil diupload!");
                        exit;
                    }
                } else {
                    $error = 'Gagal menyimpan file!';
                }
            }
        }
    }
}
?>
<?php require 'header.php'; ?>

<style>
  .tab-bar { display:flex; background:#111; border-radius:10px; padding:4px; margin-bottom:1.5rem; gap:4px; }
  .tab-btn { flex:1; padding:0.6rem; border:none; border-radius:8px; background:transparent; color:#666; font-size:0.875rem; font-weight:600; cursor:pointer; transition:all 0.2s; }
  .tab-btn.active { background:#e94560; color:#fff; }
  #cameraSection { display:none; }
  #cameraSection.active { display:block; }
  #uploadSection.hidden { display:none; }

  .camera-wrapper { position:relative; width:100%; border-radius:12px; overflow:hidden; background:#000; transition:all 0.3s; }
  .ar-1-1  { aspect-ratio:1/1; }
  .ar-4-3  { aspect-ratio:4/3; }
  .ar-16-9 { aspect-ratio:16/9; }
  .ar-3-4  { aspect-ratio:3/4; }
  #videoEl { width:100%; height:100%; object-fit:cover; display:block; }
  #frameOverlay { position:absolute; inset:0; pointer-events:none; z-index:5; }
  #countdown { position:absolute; inset:0; display:none; align-items:center; justify-content:center; font-size:8rem; font-weight:900; color:#fff; text-shadow:0 0 40px rgba(233,69,96,0.8); z-index:10; background:rgba(0,0,0,0.4); }
  #flashEl { position:absolute; inset:0; background:#fff; opacity:0; z-index:20; pointer-events:none; transition:opacity 0.05s; }

  .capture-btn { width:64px; height:64px; border-radius:50%; background:#e94560; border:4px solid #fff; cursor:pointer; transition:transform 0.1s; display:flex; align-items:center; justify-content:center; font-size:1.5rem; margin:0 auto; box-shadow:0 0 20px rgba(233,69,96,0.5); }
  .capture-btn:hover { transform:scale(1.1); }
  .capture-btn:active { transform:scale(0.95); }
  .capture-btn:disabled { background:#444; box-shadow:none; cursor:not-allowed; }

  .opt-grid-5 { display:grid; grid-template-columns:repeat(5,1fr); gap:0.4rem; margin-top:0.5rem; }
  .opt-grid-4 { display:grid; grid-template-columns:repeat(4,1fr); gap:0.4rem; margin-top:0.5rem; }
  .opt-grid-3 { display:grid; grid-template-columns:repeat(3,1fr); gap:0.4rem; margin-top:0.5rem; }
  .opt-btn { padding:0.4rem 0.2rem; border:2px solid #333; border-radius:8px; background:#111; color:#aaa; font-size:0.7rem; font-weight:600; cursor:pointer; text-align:center; transition:all 0.2s; }
  .opt-btn.active { border-color:#e94560; color:#e94560; background:rgba(233,69,96,0.1); }
  .section-label { font-size:0.72rem; font-weight:700; color:#555; text-transform:uppercase; letter-spacing:0.5px; margin-top:1rem; margin-bottom:0.4rem; }
  .toggle-row { display:flex; align-items:center; justify-content:space-between; padding:0.6rem 0.8rem; background:#111; border-radius:8px; margin-top:0.5rem; }
  .toggle-label { font-size:0.82rem; color:#aaa; font-weight:600; }
  .toggle-switch { position:relative; width:44px; height:24px; }
  .toggle-switch input { opacity:0; width:0; height:0; }
  .toggle-slider { position:absolute; cursor:pointer; inset:0; background:#333; border-radius:24px; transition:0.3s; }
  .toggle-slider:before { position:absolute; content:""; height:18px; width:18px; left:3px; bottom:3px; background:#fff; border-radius:50%; transition:0.3s; }
  input:checked + .toggle-slider { background:#e94560; }
  input:checked + .toggle-slider:before { transform:translateX(20px); }
  #timerOptions { display:none; margin-top:0.5rem; }
  #timerOptions.visible { display:block; }
</style>

<div class="container">
  <div style="max-width:680px;margin:0 auto;">

    <div class="page-header">
      <div>
        <h1 class="page-title">📸 <span>Photo Booth</span></h1>
        <p style="color:#666;margin-top:0.25rem;font-size:0.9rem;">Upload file atau gunakan kamera langsung</p>
      </div>
      <a href="index.php" class="btn btn-secondary">← Kembali</a>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="tab-bar">
      <button class="tab-btn active" onclick="switchTab('upload')">📁 Upload File</button>
      <button class="tab-btn" onclick="switchTab('camera')">📷 Kamera</button>
    </div>

    <!-- ====== UPLOAD FILE ====== -->
    <div id="uploadSection">
      <div class="card" style="padding:2rem;">
        <form action="tambah.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="mode" value="upload">
          <div style="margin-bottom:1.5rem;">
            <div id="previewBox" style="width:100%;height:220px;border:2px dashed #333;border-radius:10px;display:flex;align-items:center;justify-content:center;cursor:pointer;overflow:hidden;background:#111;position:relative;" onclick="document.getElementById('photoInput').click()">
              <div id="previewText" style="text-align:center;">
                <div style="font-size:2.5rem;margin-bottom:0.5rem;">📁</div>
                <p>Klik untuk pilih foto</p>
                <p style="font-size:0.78rem;color:#444;margin-top:0.3rem;">JPG, PNG, GIF, WEBP • Maks 5MB</p>
              </div>
              <img id="previewImg" style="display:none;width:100%;height:100%;object-fit:cover;">
            </div>
            <input type="file" id="photoInput" name="photo" accept="image/*" required style="display:none" onchange="previewPhoto(event)">
          </div>
          <div class="form-group">
            <label class="form-label">Judul Foto *</label>
            <input type="text" name="title" class="form-control" placeholder="Masukkan judul foto..." required maxlength="255">
          </div>
          <div class="form-group">
            <label class="form-label">Caption</label>
            <textarea name="caption" class="form-control" placeholder="Tambahkan deskripsi..." rows="2"></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Nama Pengunggah</label>
            <input type="text" name="uploader_name" class="form-control" value="Anonim" maxlength="100">
          </div>
          <div style="display:flex;gap:1rem;margin-top:1.5rem;">
            <button type="submit" class="btn btn-primary" style="flex:1;">📤 Upload Foto</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
          </div>
        </form>
      </div>
    </div>

    <!-- ====== CAMERA ====== -->
    <div id="cameraSection">
      <div class="card" style="padding:1.5rem;">
        <!-- Live View -->
        <div id="liveView">
          <div class="camera-wrapper ar-4-3" id="cameraWrapper">
            <video id="videoEl" autoplay playsinline muted></video>
            <canvas id="gridCanvas" style="position:absolute;inset:0;width:100%;height:100%;pointer-events:none;z-index:6;display:none;"></canvas>
            <div id="frameOverlay"></div>
            <div id="countdown"></div>
            <div id="flashEl"></div>
          </div>

          <div style="margin-top:1rem;text-align:center;">
            <div id="timerDisplay" style="font-size:0.8rem;color:#e94560;font-weight:700;margin-bottom:0.4rem;min-height:1.2rem;"></div>
            <button class="capture-btn" id="captureBtn" onclick="handleCapture()">📷</button>
            <p style="color:#555;font-size:0.75rem;margin-top:0.4rem;" id="captureHint">Tekan untuk foto</p>
          </div>

          <div class="section-label">📐 Aspek Rasio</div>
          <div class="opt-grid-5">
            <button class="opt-btn" onclick="setAspect('1-1','1/1',this)">1:1</button>
            <button class="opt-btn active" onclick="setAspect('4-3','4/3',this)">4:3</button>
            <button class="opt-btn" onclick="setAspect('16-9','16/9',this)">16:9</button>
            <button class="opt-btn" onclick="setAspect('3-4','3/4',this)">3:4</button>
            <button class="opt-btn" onclick="setAspect('9-16','9/16',this)">9:16</button>
          </div>

          <div class="section-label">⏱️ Timer</div>
          <div class="toggle-row">
            <span class="toggle-label">Gunakan Timer Countdown</span>
            <label class="toggle-switch">
              <input type="checkbox" id="timerToggle" checked onchange="toggleTimer(this)">
              <span class="toggle-slider"></span>
            </label>
          </div>
          <div id="timerOptions" class="visible">
            <div class="opt-grid-3">
              <button class="opt-btn active" onclick="setTimer(3,this)">3 detik</button>
              <button class="opt-btn" onclick="setTimer(5,this)">5 detik</button>
              <button class="opt-btn" onclick="setTimer(10,this)">10 detik</button>
            </div>
          </div>

          <div class="section-label">⊞ Grid</div>
          <div class="opt-grid-4">
            <button class="opt-btn active" onclick="setGrid('none',this)">❌ Off</button>
            <button class="opt-btn" onclick="setGrid('3x3',this)">3×3</button>
            <button class="opt-btn" onclick="setGrid('2x2',this)">2×2</button>
            <button class="opt-btn" onclick="setGrid('cross',this)">✛ Cross</button>
          </div>

          <div class="section-label">🎨 Filter</div>
          <div class="opt-grid-5">
            <button class="opt-btn active" onclick="setFilter('none',this)">Normal</button>
            <button class="opt-btn" onclick="setFilter('grayscale',this)">B&W</button>
            <button class="opt-btn" onclick="setFilter('sepia',this)">Sepia</button>
            <button class="opt-btn" onclick="setFilter('invert',this)">Invert</button>
            <button class="opt-btn" onclick="setFilter('warm',this)">🔥 Warm</button>
            <button class="opt-btn" onclick="setFilter('cool',this)">❄️ Cool</button>
            <button class="opt-btn" onclick="setFilter('vintage',this)">📼 Vintage</button>
            <button class="opt-btn" onclick="setFilter('bright',this)">✨ Bright</button>
            <button class="opt-btn" onclick="setFilter('dark',this)">🌑 Dark</button>
            <button class="opt-btn" onclick="setFilter('soft',this)">💫 Soft</button>
          </div>

          <div class="section-label">🖼️ Bingkai</div>
          <div class="opt-grid-4">
            <button class="opt-btn active" onclick="setFrame('none',this)">❌ Tanpa</button>
            <button class="opt-btn" onclick="setFrame('classic',this)">🤍 Classic</button>
            <button class="opt-btn" onclick="setFrame('polaroid',this)">📷 Polaroid</button>
            <button class="opt-btn" onclick="setFrame('love',this)">💕 Love</button>
            <button class="opt-btn" onclick="setFrame('birthday',this)">🎂 Party</button>
            <button class="opt-btn" onclick="setFrame('vintage',this)">🌸 Vintage</button>
            <button class="opt-btn" onclick="setFrame('neon',this)">🌈 Neon</button>
            <button class="opt-btn" onclick="setFrame('film',this)">🎞️ Film</button>
          </div>

          <div style="display:flex;gap:0.75rem;margin-top:1.25rem;">
            <button class="btn btn-secondary" onclick="flipCamera()" style="flex:1;">🔄 Flip</button>
            <button class="btn btn-secondary" onclick="stopCamera()" style="flex:1;">⏹️ Stop</button>
          </div>
        </div>

        <!-- Captured View -->
        <div id="capturedView" style="display:none;">
          <div style="position:relative;border-radius:12px;overflow:hidden;background:#000;">
            <img id="capturedImg" style="width:100%;object-fit:cover;display:block;">
            <div id="capturedFrameOverlay" style="position:absolute;inset:0;pointer-events:none;"></div>
          </div>
          <div style="display:flex;gap:0.75rem;margin-top:1rem;">
            <button class="btn btn-secondary" onclick="retake()" style="flex:1;">🔄 Foto Ulang</button>
            <button class="btn btn-primary" onclick="showSaveForm()" style="flex:1;">✅ Gunakan Foto Ini</button>
          </div>
        </div>

        <!-- Save Form -->
        <div id="saveForm" style="display:none;margin-top:1.5rem;border-top:1px solid #222;padding-top:1.5rem;">
          <form action="tambah.php" method="POST">
            <input type="hidden" name="mode" value="camera">
            <input type="hidden" name="imageData" id="imageDataInput">
            <div class="form-group">
              <label class="form-label">Judul Foto *</label>
              <input type="text" name="title" class="form-control" placeholder="Masukkan judul foto..." required maxlength="255">
            </div>
            <div class="form-group">
              <label class="form-label">Caption</label>
              <textarea name="caption" class="form-control" placeholder="Tambahkan deskripsi..." rows="2"></textarea>
            </div>
            <div class="form-group">
              <label class="form-label">Nama Pengunggah</label>
              <input type="text" name="uploader_name" class="form-control" value="Anonim" maxlength="100">
            </div>
            <div style="display:flex;gap:1rem;margin-top:1rem;">
              <button type="submit" class="btn btn-primary" style="flex:1;">💾 Simpan ke Galeri</button>
              <button type="button" class="btn btn-secondary" onclick="retake()">Batal</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<canvas id="captureCanvas" style="display:none;"></canvas>

<script>
let stream=null, facingMode='user', currentFilter='none', currentFrame='none';
let currentGrid='none', useTimer=true, timerSeconds=3, currentAR='4/3';
let countdownInterval=null;

const filterCSS={none:'',grayscale:'grayscale(100%)',sepia:'sepia(100%)',invert:'invert(100%)',
  warm:'sepia(40%) saturate(150%) brightness(1.1)',cool:'saturate(80%) hue-rotate(30deg)',
  vintage:'sepia(50%) contrast(90%) brightness(90%)',bright:'brightness(130%) contrast(110%)',
  dark:'brightness(70%) contrast(120%)',soft:'blur(0.8px) brightness(105%)'};

function switchTab(tab) {
  document.querySelectorAll('.tab-btn').forEach((b,i)=>b.classList.toggle('active',(tab==='upload'&&i===0)||(tab==='camera'&&i===1)));
  document.getElementById('uploadSection').classList.toggle('hidden',tab==='camera');
  document.getElementById('cameraSection').classList.toggle('active',tab==='camera');
  if(tab==='camera') startCamera(); else stopCamera();
}

async function startCamera() {
  try {
    if(stream) stream.getTracks().forEach(t=>t.stop());
    stream = await navigator.mediaDevices.getUserMedia({video:{facingMode,width:{ideal:1280},height:{ideal:960}},audio:false});
    const v=document.getElementById('videoEl');
    v.srcObject=stream; v.style.filter=filterCSS[currentFilter]||'';
    v.style.transform=facingMode==='user'?'scaleX(-1)':'';
    setTimeout(drawGrid,300);
  } catch(e){ alert('Tidak bisa akses kamera.\n'+e.message); }
}

function stopCamera(){ if(stream){stream.getTracks().forEach(t=>t.stop());stream=null;} if(countdownInterval){clearInterval(countdownInterval);countdownInterval=null;} }
function flipCamera(){ facingMode=facingMode==='user'?'environment':'user'; startCamera(); }

function setAspect(cls,ratio,btn){
  currentAR=ratio;
  const w=document.getElementById('cameraWrapper');
  w.className=`camera-wrapper ar-${cls}`;
  btn.parentElement.querySelectorAll('.opt-btn').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active'); setTimeout(drawGrid,100);
}

function toggleTimer(el){ useTimer=el.checked; document.getElementById('timerOptions').classList.toggle('visible',useTimer); }
function setTimer(sec,btn){ timerSeconds=sec; btn.parentElement.querySelectorAll('.opt-btn').forEach(b=>b.classList.remove('active')); btn.classList.add('active'); }

function setGrid(type,btn){
  currentGrid=type;
  btn.parentElement.querySelectorAll('.opt-btn').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active'); drawGrid();
}

function drawGrid(){
  const canvas=document.getElementById('gridCanvas');
  const wrapper=document.getElementById('cameraWrapper');
  if(!canvas||!wrapper) return;
  const W=wrapper.offsetWidth, H=wrapper.offsetHeight;
  canvas.width=W; canvas.height=H;
  if(currentGrid==='none'){ canvas.style.display='none'; return; }
  canvas.style.display='block';
  const ctx=canvas.getContext('2d');
  ctx.clearRect(0,0,W,H);
  ctx.strokeStyle='rgba(255,255,255,0.4)'; ctx.lineWidth=1;
  if(currentGrid==='3x3'){
    [1,2].forEach(i=>{ ctx.beginPath();ctx.moveTo(W*i/3,0);ctx.lineTo(W*i/3,H);ctx.stroke(); ctx.beginPath();ctx.moveTo(0,H*i/3);ctx.lineTo(W,H*i/3);ctx.stroke(); });
  } else if(currentGrid==='2x2'){
    ctx.beginPath();ctx.moveTo(W/2,0);ctx.lineTo(W/2,H);ctx.stroke();
    ctx.beginPath();ctx.moveTo(0,H/2);ctx.lineTo(W,H/2);ctx.stroke();
  } else if(currentGrid==='cross'){
    ctx.strokeStyle='rgba(255,255,255,0.5)'; ctx.lineWidth=1.5;
    ctx.beginPath();ctx.moveTo(W/2,0);ctx.lineTo(W/2,H);ctx.stroke();
    ctx.beginPath();ctx.moveTo(0,H/2);ctx.lineTo(W,H/2);ctx.stroke();
    ctx.beginPath();ctx.arc(W/2,H/2,Math.min(W,H)*0.06,0,Math.PI*2);
    ctx.strokeStyle='rgba(233,69,96,0.7)';ctx.stroke();
  }
}
window.addEventListener('resize',()=>{ if(currentGrid!=='none') drawGrid(); });

function setFilter(f,btn){ currentFilter=f; btn.parentElement.querySelectorAll('.opt-btn').forEach(b=>b.classList.remove('active')); btn.classList.add('active'); document.getElementById('videoEl').style.filter=filterCSS[f]||''; }

function setFrame(f,btn){ currentFrame=f; btn.parentElement.querySelectorAll('.opt-btn').forEach(b=>b.classList.remove('active')); btn.classList.add('active'); drawFrameOverlay('frameOverlay',f); }

function drawFrameOverlay(id,frame){
  const el=document.getElementById(id); if(!el) return;
  el.innerHTML=''; el.style.cssText='position:absolute;inset:0;pointer-events:none;';
  if(frame==='none') return;
  const frames={
    classic:()=>{ el.style.border='16px solid white'; },
    polaroid:()=>{ el.style.border='12px solid white'; el.style.borderBottom='52px solid white'; el.innerHTML='<div style="position:absolute;bottom:0;left:0;right:0;height:52px;display:flex;align-items:center;justify-content:center;"><span style="color:#bbb;font-size:0.75rem;">📷 SnapBooth</span></div>'; },
    love:()=>{ el.style.border='10px solid #ff69b4'; el.innerHTML='<span style="position:absolute;top:6px;left:6px;font-size:1.4rem;">💕</span><span style="position:absolute;top:6px;right:6px;font-size:1.4rem;">💕</span><span style="position:absolute;bottom:6px;left:6px;font-size:1.4rem;">💕</span><span style="position:absolute;bottom:6px;right:6px;font-size:1.4rem;">💕</span>'; },
    birthday:()=>{ el.style.border='10px solid #FFD700'; el.innerHTML='<span style="position:absolute;top:4px;left:4px;font-size:1.3rem;">🎂</span><span style="position:absolute;top:4px;right:4px;font-size:1.3rem;">🎉</span><span style="position:absolute;bottom:4px;left:4px;font-size:1.3rem;">🎊</span><span style="position:absolute;bottom:4px;right:4px;font-size:1.3rem;">🎈</span>'; },
    vintage:()=>{ el.style.border='12px solid #c8a96e'; el.style.boxShadow='inset 0 0 40px rgba(0,0,0,0.4)'; el.innerHTML='<span style="position:absolute;top:8px;left:8px;font-size:1.2rem;">🌸</span><span style="position:absolute;top:8px;right:8px;font-size:1.2rem;">🌸</span><span style="position:absolute;bottom:8px;left:8px;font-size:1.2rem;">🌸</span><span style="position:absolute;bottom:8px;right:8px;font-size:1.2rem;">🌸</span>'; },
    neon:()=>{ el.style.border='4px solid #00ffff'; el.style.boxShadow='0 0 20px #00ffff,inset 0 0 20px rgba(0,255,255,0.05)'; },
    film:()=>{ const s=side=>`<div style="position:absolute;top:0;${side}:0;bottom:0;width:28px;background:rgba(0,0,0,0.85);display:flex;flex-direction:column;justify-content:space-around;align-items:center;padding:8px 0;">${'<div style="width:14px;height:10px;background:#fff;border-radius:2px;opacity:0.85;"></div>'.repeat(7)}</div>`; el.innerHTML=s('left')+s('right'); }
  };
  if(frames[frame]) frames[frame]();
}

function handleCapture(){ if(useTimer) startCountdown(); else capturePhoto(); }

function startCountdown(){
  const cd=document.getElementById('countdown'), btn=document.getElementById('captureBtn'), disp=document.getElementById('timerDisplay');
  btn.disabled=true; cd.style.display='flex'; let n=timerSeconds; cd.textContent=n;
  countdownInterval=setInterval(()=>{ n--; if(n>0){cd.textContent=n;disp.textContent=`📸 Siap-siap... ${n}`;}
  else{clearInterval(countdownInterval);cd.style.display='none';disp.textContent='';btn.disabled=false;capturePhoto();}},1000);
}

function capturePhoto(){
  const fl=document.getElementById('flashEl'); fl.style.opacity='1'; setTimeout(()=>{fl.style.opacity='0';},150);
  const video=document.getElementById('videoEl'), canvas=document.getElementById('captureCanvas');
  const W=video.videoWidth||1280, H=video.videoHeight||960;
  const [arW,arH]=currentAR.split('/').map(Number);
  let srcX=0,srcY=0,srcW=W,srcH=H;
  const tR=arW/arH, vR=W/H;
  if(Math.abs(tR-vR)>0.01){ if(tR>vR){srcH=W/tR;srcY=(H-srcH)/2;}else{srcW=H*tR;srcX=(W-srcW)/2;} }
  const oW=Math.round(srcW), oH=Math.round(srcH);
  canvas.width=oW; canvas.height=oH;
  const ctx=canvas.getContext('2d');
  if(facingMode==='user'){ctx.translate(oW,0);ctx.scale(-1,1);}
  ctx.filter=filterCSS[currentFilter]||'none';
  ctx.drawImage(video,srcX,srcY,srcW,srcH,0,0,oW,oH);
  ctx.filter='none';
  if(facingMode==='user') ctx.setTransform(1,0,0,1,0,0);
  bakeFrame(ctx,oW,oH,currentFrame);
  const dataURL=canvas.toDataURL('image/jpeg',0.92);
  document.getElementById('capturedImg').src=dataURL;
  drawFrameOverlay('capturedFrameOverlay',currentFrame);
  document.getElementById('liveView').style.display='none';
  document.getElementById('capturedView').style.display='block';
  document.getElementById('saveForm').style.display='none';
  stopCamera();
}

function bakeFrame(ctx,W,H,frame){
  if(frame==='none') return;
  if(frame==='classic'){ctx.strokeStyle='#fff';ctx.lineWidth=16;ctx.strokeRect(8,8,W-16,H-16);}
  else if(frame==='polaroid'){ctx.fillStyle='#fff';ctx.fillRect(0,0,W,12);ctx.fillRect(0,H-52,W,52);ctx.fillRect(0,0,12,H);ctx.fillRect(W-12,0,12,H);ctx.fillStyle='#bbb';ctx.font=`${W*0.022}px Arial`;ctx.textAlign='center';ctx.fillText('📷 SnapBooth',W/2,H-18);}
  else if(frame==='love'){ctx.strokeStyle='#ff69b4';ctx.lineWidth=10;ctx.strokeRect(5,5,W-10,H-10);ctx.font=`${W*0.045}px Arial`;[[20,32],[W-55,32],[20,H-12],[W-55,H-12]].forEach(([x,y])=>ctx.fillText('💕',x,y));}
  else if(frame==='birthday'){ctx.strokeStyle='#FFD700';ctx.lineWidth=10;ctx.strokeRect(5,5,W-10,H-10);ctx.font=`${W*0.05}px Arial`;[['🎂',15,38],['🎉',W-58,38],['🎊',15,H-10],['🎈',W-58,H-10]].forEach(([e,x,y])=>ctx.fillText(e,x,y));}
  else if(frame==='vintage'){const g=ctx.createRadialGradient(W/2,H/2,H*0.3,W/2,H/2,H*0.9);g.addColorStop(0,'transparent');g.addColorStop(1,'rgba(0,0,0,0.45)');ctx.fillStyle=g;ctx.fillRect(0,0,W,H);ctx.strokeStyle='#c8a96e';ctx.lineWidth=12;ctx.strokeRect(6,6,W-12,H-12);}
  else if(frame==='neon'){ctx.strokeStyle='#00ffff';ctx.lineWidth=4;ctx.shadowColor='#00ffff';ctx.shadowBlur=20;ctx.strokeRect(2,2,W-4,H-4);ctx.shadowBlur=0;}
  else if(frame==='film'){const sw=28;ctx.fillStyle='rgba(0,0,0,0.85)';ctx.fillRect(0,0,sw,H);ctx.fillRect(W-sw,0,sw,H);ctx.fillStyle='rgba(255,255,255,0.85)';for(let i=1;i<=7;i++){const y=i*(H/8)-5;[7,W-sw+7].forEach(x=>{ctx.beginPath();ctx.roundRect(x,y,14,10,2);ctx.fill();});}}
}

function retake(){ document.getElementById('capturedView').style.display='none'; document.getElementById('saveForm').style.display='none'; document.getElementById('liveView').style.display='block'; startCamera(); setTimeout(drawGrid,300); }
function showSaveForm(){ document.getElementById('imageDataInput').value=document.getElementById('captureCanvas').toDataURL('image/jpeg',0.92); document.getElementById('saveForm').style.display='block'; document.getElementById('saveForm').scrollIntoView({behavior:'smooth'}); }

function previewPhoto(event){
  const file=event.target.files[0]; if(!file) return;
  if(file.size>5*1024*1024){alert('File terlalu besar! Maks 5MB.');event.target.value='';return;}
  const r=new FileReader();
  r.onload=e=>{document.getElementById('previewText').style.display='none';const img=document.getElementById('previewImg');img.src=e.target.result;img.style.display='block';document.getElementById('previewBox').style.borderColor='#e94560';};
  r.readAsDataURL(file);
}
</script>

<?php require 'footer.php'; ?>
