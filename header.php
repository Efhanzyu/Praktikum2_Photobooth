<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>📸 SnapBooth - Web Photo Booth</title>
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif; background:#0f0f0f; color:#e0e0e0; min-height:100vh; }

    nav {
      background:linear-gradient(135deg,#1a1a2e,#16213e);
      padding:0 2rem; display:flex; align-items:center;
      justify-content:space-between; height:64px;
      border-bottom:2px solid #e94560; position:sticky; top:0; z-index:100;
      box-shadow:0 4px 20px rgba(233,69,96,0.3);
    }
    .nav-brand { font-size:1.5rem; font-weight:800; color:#fff; text-decoration:none; display:flex; align-items:center; gap:0.5rem; }
    .nav-brand span { color:#e94560; }
    .nav-links { display:flex; gap:0.5rem; }
    .nav-links a { color:#ccc; text-decoration:none; padding:0.5rem 1rem; border-radius:8px; font-size:0.9rem; font-weight:500; transition:all 0.2s; }
    .nav-links a:hover, .nav-links a.active { background:#e94560; color:#fff; }

    .container { max-width:1200px; margin:0 auto; padding:2rem 1.5rem; }

    .alert { padding:1rem 1.5rem; border-radius:10px; margin-bottom:1.5rem; font-weight:500; }
    .alert-success { background:rgba(34,197,94,0.15); border:1px solid rgba(34,197,94,0.4); color:#4ade80; }
    .alert-error   { background:rgba(239,68,68,0.15);  border:1px solid rgba(239,68,68,0.4);  color:#f87171; }

    .btn { display:inline-flex; align-items:center; gap:0.4rem; padding:0.6rem 1.2rem; border-radius:8px; border:none; font-size:0.875rem; font-weight:600; cursor:pointer; text-decoration:none; transition:all 0.2s; }
    .btn-primary   { background:#e94560; color:white; }
    .btn-primary:hover { background:#c73652; transform:translateY(-1px); }
    .btn-secondary { background:#2d2d2d; color:#ccc; border:1px solid #444; }
    .btn-secondary:hover { background:#3d3d3d; }
    .btn-warning   { background:#f59e0b; color:#1a1a1a; }
    .btn-warning:hover { background:#d97706; }
    .btn-danger    { background:#ef4444; color:white; }
    .btn-danger:hover { background:#dc2626; }
    .btn-success   { background:#22c55e; color:white; }
    .btn-success:hover { background:#16a34a; }
    .btn-sm { padding:0.4rem 0.8rem; font-size:0.8rem; }

    .form-group { margin-bottom:1.25rem; }
    .form-label { display:block; margin-bottom:0.5rem; font-size:0.875rem; font-weight:600; color:#a0a0a0; text-transform:uppercase; letter-spacing:0.5px; }
    .form-control { width:100%; padding:0.75rem 1rem; background:#1e1e1e; border:1px solid #333; border-radius:8px; color:#e0e0e0; font-size:0.95rem; transition:border-color 0.2s; }
    .form-control:focus { outline:none; border-color:#e94560; box-shadow:0 0 0 3px rgba(233,69,96,0.15); }
    textarea.form-control { resize:vertical; min-height:100px; }

    .card { background:#1a1a2e; border:1px solid #2a2a4a; border-radius:12px; overflow:hidden; transition:transform 0.2s, box-shadow 0.2s; }
    .card:hover { transform:translateY(-4px); box-shadow:0 12px 40px rgba(233,69,96,0.2); }

    .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:2rem; flex-wrap:wrap; gap:1rem; }
    .page-title { font-size:1.75rem; font-weight:800; color:#fff; }
    .page-title span { color:#e94560; }

    footer { text-align:center; padding:2rem; color:#555; font-size:0.85rem; border-top:1px solid #222; margin-top:4rem; }

    /* QR Modal */
    .modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.8); z-index:1000; align-items:center; justify-content:center; backdrop-filter:blur(4px); }
    .modal-overlay.active { display:flex; }
    .modal-box { background:#1a1a2e; border:1px solid #2a2a4a; border-radius:16px; padding:2rem; max-width:340px; width:90%; text-align:center; animation:popIn 0.2s ease; }
    @keyframes popIn { from{transform:scale(0.85);opacity:0} to{transform:scale(1);opacity:1} }
    #qrContainer { background:#fff; border-radius:12px; padding:1rem; display:inline-block; margin-bottom:1.25rem; }
  </style>
</head>
<body>
<nav>
  <a href="index.php" class="nav-brand">📸 <span>Snap</span>Booth</a>
  <div class="nav-links">
    <a href="index.php" <?= (basename($_SERVER['PHP_SELF'])=='index.php') ? 'class="active"' : '' ?>>🏠 Galeri</a>
    <a href="tambah.php" <?= (basename($_SERVER['PHP_SELF'])=='tambah.php') ? 'class="active"' : '' ?>>➕ Upload Foto</a>
  </div>
</nav>
