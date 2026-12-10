<?php
/**
 * CBT PRO v4.3 — Halaman Pemeriksaan Kesiapan Server 100% Offline
 */
require_once __DIR__ . '/config.php';

$checks = [
    ['label' => 'FontAwesome CSS (Ikon Lokal)', 'path' => 'assets/css/all.min.css', 'min' => 50000],
    ['label' => 'FontAwesome Solid Webfont', 'path' => 'assets/webfonts/fa-solid-900.woff2', 'min' => 50000],
    ['label' => 'FontAwesome Regular Webfont', 'path' => 'assets/webfonts/fa-regular-400.woff2', 'min' => 10000],
    ['label' => 'SheetJS Excel (Impor/Ekspor .xlsx)', 'path' => 'assets/js/xlsx.full.min.js', 'min' => 400000],
    ['label' => 'MathJax 3 SVG Mandiri (Rumus Matematika)', 'path' => 'assets/js/tex-svg.js', 'min' => 500000],
    ['label' => 'CSS Font Lokal (Inter, Amiri & Noto Naskh Arabic)', 'path' => 'assets/css/fonts.css', 'min' => 500],
    ['label' => 'Logo Default Lokal', 'path' => 'uploads/default_logo.svg', 'min' => 100],
];

$fontFiles = glob(__DIR__ . '/assets/fonts/*.woff2') ?: [];
$zipOk = class_exists('ZipArchive');
$dbOk = false;
$dbErr = '';
try {
    getDB()->query('SELECT 1');
    $dbOk = true;
} catch (Throwable $e) {
    $dbErr = $e->getMessage();
}

$allReady = $zipOk && $dbOk && count($fontFiles) > 0;
foreach ($checks as &$c) {
    $full = __DIR__ . '/' . $c['path'];
    $size = file_exists($full) ? filesize($full) : 0;
    $c['size'] = $size;
    $c['ok'] = ($size >= $c['min']);
    if (!$c['ok']) $allReady = false;
}
unset($c);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Verifikasi Aset Offline — CBT Pro v4.3</title>
  <link rel="stylesheet" href="assets/css/fonts.css">
  <link rel="stylesheet" href="assets/css/all.min.css">
  <script>
    window.MathJax = { tex: { inlineMath: [['\\(', '\\)']] }, svg: { fontCache: 'global' } };
  </script>
  <script async src="assets/js/tex-svg.js"></script>
  <style>
    body { font-family: 'Inter', 'Segoe UI', Arial, sans-serif; background: #f1f5f9; color: #0f172a; padding: 24px; }
    .box { max-width: 820px; margin: 0 auto; background: #fff; border-radius: 14px; padding: 26px; box-shadow: 0 4px 16px rgba(15,23,42,.08); }
    h1 { font-size: 20px; margin: 0 0 6px; color: #1e3a8a; }
    .banner { padding: 14px 16px; border-radius: 10px; font-weight: 700; margin: 16px 0; }
    .ok { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    .err { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 13.5px; }
    th, td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
    th { background: #f8fafc; }
    .badge { padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; }
    .b-ok { background: #dcfce7; color: #166534; }
    .b-no { background: #fee2e2; color: #991b1b; }
    .test-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; margin-top: 18px; }
    .test-card { border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px; background: #f8fafc; }
    .arab { direction: rtl; font-family: 'Noto Naskh Arabic', 'Amiri', 'Traditional Arabic', serif; font-size: 22px; line-height: 2; }
  </style>
</head>
<body>
  <div class="box">
    <h1><i class="fa-solid fa-server"></i> Pemeriksaan Kesiapan Server 100% Offline — CBT Pro v4.3</h1>
    <p style="color:#64748b; margin:0;">Buka halaman ini setelah menjalankan <code>download_assets_offline.bat</code> (dan setelah Wi-Fi/internet diputus).</p>

    <div class="banner <?= $allReady ? 'ok' : 'err' ?>">
      <?= $allReady
          ? 'SEMUA ASET & SISTEM SIAP 100% OFFLINE! Anda dapat memutus koneksi internet sepenuhnya.'
          : 'BELUM LENGKAP: Jalankan download_assets_offline.bat satu kali saat komputer terhubung internet, lalu muat ulang halaman ini.' ?>
    </div>

    <table>
      <thead>
        <tr><th>Komponen / Berkas Lokal</th><th>Lokasi / Info</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php foreach ($checks as $c): ?>
        <tr>
          <td><strong><?= htmlspecialchars($c['label']) ?></strong></td>
          <td><code><?= htmlspecialchars($c['path']) ?></code> (<?= round($c['size']/1024, 1) ?> KB)</td>
          <td><span class="badge <?= $c['ok'] ? 'b-ok' : 'b-no' ?>"><?= $c['ok'] ? 'SIAP' : 'BELUM ADA' ?></span></td>
        </tr>
        <?php endforeach; ?>
        <tr>
          <td><strong>Berkas Font Lokal (.woff2)</strong></td>
          <td><code>assets/fonts/</code> (<?= count($fontFiles) ?> berkas)</td>
          <td><span class="badge <?= count($fontFiles) > 0 ? 'b-ok' : 'b-no' ?>"><?= count($fontFiles) > 0 ? 'SIAP' : 'BELUM ADA' ?></span></td>
        </tr>
        <tr>
          <td><strong>Ekstensi PHP ZipArchive (Impor .docx)</strong></td>
          <td><code>php.ini -> extension=zip</code></td>
          <td><span class="badge <?= $zipOk ? 'b-ok' : 'b-no' ?>"><?= $zipOk ? 'AKTIF' : 'NONAKTIF' ?></span></td>
        </tr>
        <tr>
          <td><strong>Koneksi Database MySQL (<?= htmlspecialchars(DB_NAME) ?>)</strong></td>
          <td><code><?= $dbOk ? 'Terhubung ke ' . htmlspecialchars(DB_HOST) : htmlspecialchars($dbErr) ?></code></td>
          <td><span class="badge <?= $dbOk ? 'b-ok' : 'b-no' ?>"><?= $dbOk ? 'TERHUBUNG' : 'GAGAL' ?></span></td>
        </tr>
      </tbody>
    </table>

    <div class="test-grid">
      <div class="test-card">
        <div style="font-weight:700; margin-bottom:6px;">Uji Ikon Lokal</div>
        <div style="font-size:22px; color:#1d4ed8;">
          <i class="fa-solid fa-circle-check"></i>
          <i class="fa-solid fa-user-graduate"></i>
          <i class="fa-solid fa-file-word"></i>
          <i class="fa-solid fa-print"></i>
        </div>
      </div>
      <div class="test-card">
        <div style="font-weight:700; margin-bottom:6px;">Uji Rumus MathJax SVG</div>
        <div style="font-size:16px;">\(\frac{-b \pm \sqrt{b^2 - 4ac}}{2a}\)</div>
      </div>
      <div class="test-card">
        <div style="font-weight:700; margin-bottom:6px;">Uji Font Arab &amp; Harakat</div>
        <div class="arab">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</div>
      </div>
    </div>

    <div style="margin-top:18px;">
      <a href="index.html" style="display:inline-block; background:#1d4ed8; color:#fff; padding:10px 18px; border-radius:8px; text-decoration:none; font-weight:700;">Buka Aplikasi CBT Pro v4.3</a>
    </div>
  </div>
</body>
</html>
