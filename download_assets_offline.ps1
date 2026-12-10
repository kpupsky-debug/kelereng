# ============================================================================
# CBT PRO v4.3 — PENGUNDUH ASET LOKAL 100% OFFLINE (WINDOWS POWERSHELL)
# Jalankan SATU KALI saat komputer memiliki koneksi internet.
# Setelah selesai, server CBT dapat diputus dari internet sepenuhnya.
# ============================================================================
$ErrorActionPreference = "Stop"
[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12

$root = $PSScriptRoot
$dirs = @(
    (Join-Path $root "assets\css"),
    (Join-Path $root "assets\webfonts"),
    (Join-Path $root "assets\js"),
    (Join-Path $root "assets\fonts")
)
foreach ($d in $dirs) {
    if (-not (Test-Path $d)) { New-Item -ItemType Directory -Path $d -Force | Out-Null }
}

$ua = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36"
$failed = 0

function Download-Asset {
    param([string]$Url, [string]$OutFile, [string]$Label)
    try {
        Write-Host "[UNDUH] $Label ..." -ForegroundColor Cyan
        Invoke-WebRequest -Uri $Url -OutFile $OutFile -UseBasicParsing -Headers @{ "User-Agent" = $ua } -TimeoutSec 60
        $sz = (Get-Item $OutFile).Length
        if ($sz -lt 500) { throw "Ukuran file terlalu kecil ($sz bytes)." }
        Write-Host "  [OK] Tersimpan ($([math]::Round($sz/1KB, 1)) KB)" -ForegroundColor Green
    } catch {
        Write-Host "  [GAGAL] $Label : $($_.Exception.Message)" -ForegroundColor Red
        $script:failed++
    }
}

Write-Host "======================================================================" -ForegroundColor Yellow
Write-Host "  CBT PRO v4.3 — PERSIAPAN ASET LOKAL 100% OFFLINE (TANPA INTERNET)" -ForegroundColor Yellow
Write-Host "======================================================================" -ForegroundColor Yellow
Write-Host ""

# 1. FontAwesome 6.5.1 CSS & Webfonts (Free Solid, Regular, Brands)
Download-Asset "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" (Join-Path $root "assets\css\all.min.css") "FontAwesome 6.5.1 CSS"
Download-Asset "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/webfonts/fa-solid-900.woff2" (Join-Path $root "assets\webfonts\fa-solid-900.woff2") "FontAwesome Solid (WOFF2)"
Download-Asset "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/webfonts/fa-solid-900.ttf" (Join-Path $root "assets\webfonts\fa-solid-900.ttf") "FontAwesome Solid (TTF)"
Download-Asset "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/webfonts/fa-regular-400.woff2" (Join-Path $root "assets\webfonts\fa-regular-400.woff2") "FontAwesome Regular (WOFF2)"
Download-Asset "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/webfonts/fa-regular-400.ttf" (Join-Path $root "assets\webfonts\fa-regular-400.ttf") "FontAwesome Regular (TTF)"
Download-Asset "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/webfonts/fa-brands-400.woff2" (Join-Path $root "assets\webfonts\fa-brands-400.woff2") "FontAwesome Brands (WOFF2)"

# 2. SheetJS (Excel Import/Export)
Download-Asset "https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" (Join-Path $root "assets\js\xlsx.full.min.js") "SheetJS Excel (xlsx.full.min.js)"

# 3. MathJax 3 Single-File SVG (100% mandiri tanpa font eksternal)
Download-Asset "https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-svg.js" (Join-Path $root "assets\js\tex-svg.js") "MathJax 3 SVG Mandiri (tex-svg.js)"

# 4. Google Fonts Lokal (Inter + Amiri + Noto Naskh Arabic)
Write-Host "[UNDUH] Google Fonts (Inter, Amiri, Noto Naskh Arabic) ..." -ForegroundColor Cyan
try {
    $gfUrl = "https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Inter:wght@400;500;600;700;800&family=Noto+Naskh+Arabic:wght@400;600;700&family=Noto+Sans+Balinese:wght@400;700&family=Noto+Sans+Batak&family=Noto+Sans+Buginese&family=Noto+Sans+Javanese:wght@400;700&family=Noto+Sans+Rejang&family=Noto+Sans+Sundanese:wght@400;700&display=swap"
    $resp = Invoke-WebRequest -Uri $gfUrl -UseBasicParsing -Headers @{ "User-Agent" = $ua } -TimeoutSec 60
    $cssText = $resp.Content
    $matches = [regex]::Matches($cssText, 'https://fonts\.gstatic\.com/[^\)\s''"]+')
    $seen = @{}
    $idx = 0
    foreach ($m in $matches) {
        $fUrl = $m.Value
        if ($seen.ContainsKey($fUrl)) { continue }
        $idx++
        $ext = [System.IO.Path]::GetExtension(($fUrl -split '\?')[0])
        if (-not $ext) { $ext = ".woff2" }
        $localName = ("font_{0:D2}{1}" -f $idx, $ext)
        $localPath = Join-Path $root ("assets\fonts\" + $localName)
        Invoke-WebRequest -Uri $fUrl -OutFile $localPath -UseBasicParsing -Headers @{ "User-Agent" = $ua } -TimeoutSec 60
        $seen[$fUrl] = $localName
    }
    foreach ($kv in $seen.GetEnumerator()) {
        $cssText = $cssText.Replace($kv.Key, "../fonts/" + $kv.Value)
    }
    Set-Content -Path (Join-Path $root "assets\css\fonts.css") -Value $cssText -Encoding UTF8
    Write-Host "  [OK] Berhasil mengunduh $idx berkas font lokal ke assets\fonts\ dan membuat assets\css\fonts.css" -ForegroundColor Green
} catch {
    Write-Host "  [GAGAL] Google Fonts : $($_.Exception.Message)" -ForegroundColor Red
    $script:failed++
}

Write-Host ""
Write-Host "======================================================================" -ForegroundColor Yellow
if ($failed -eq 0) {
    Write-Host "  SELESAI! Seluruh aset offline berhasil diunduh tanpa error." -ForegroundColor Green
    Write-Host "  Buka http://localhost/<nama-folder>/cek_aset_offline.php untuk verifikasi." -ForegroundColor Green
} else {
    Write-Host "  SELESAI DENGAN $failed KEGAGALAN. Pastikan koneksi internet aktif lalu jalankan ulang." -ForegroundColor Red
}
Write-Host "======================================================================" -ForegroundColor Yellow
