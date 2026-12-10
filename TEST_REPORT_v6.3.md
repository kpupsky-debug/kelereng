# Laporan Pengujian — CAT/CBT KPU Pasangkayu v6.3

Tanggal pemeriksaan paket: 9 Desember 2026

## Pengujian yang benar-benar dijalankan

| Pemeriksaan | Hasil aktual | Catatan |
|---|---|---|
| Ekstraksi arsip ZIP | LULUS | 60 entri awal berhasil diekstrak tanpa error |
| `php -l` pada file PHP | LULUS | `api.php`, `config.php`, `cek_aset_offline.php` tidak memiliki syntax error (PHP 8.4.24) |
| `node --check` JavaScript inline | LULUS | Dua blok JavaScript inline lolos pemeriksaan sintaks |
| Password hashing baru | LULUS | Uji PHP lokal: `password_hash` dan `password_verify` berhasil |
| Kompatibilitas hash SHA-256 lama | LULUS | Uji PHP lokal: hash lama tervalidasi, hash salah ditolak |
| Struktur aset offline | LULUS | SheetJS, MathJax, font dan ikon tersedia sebagai file lokal |
| Pemeriksaan berkas `.htaccess` | STATIS | Aturan dibuat; belum dieksekusi di Apache pada sesi pengujian ini |
| Validasi helper unggah gambar | LULUS (CLI) | PNG valid diterima; MIME yang tidak cocok ditolak. Belum dilakukan upload end-to-end melalui browser/API |

## Belum dapat diklaim lulus
- Login/logout end-to-end dengan MySQL/MariaDB.
- Pengujian seluruh role dan 54 permission key pada endpoint aktual.
- CRUD seluruh modul dengan data uji.
- Pengujian migrasi database pada salinan database produksi.
- Pengujian backup dan restore aktual.
- Uji browser desktop/tablet/ponsel dan aksesibilitas visual.
- Uji performa dengan volume peserta/ujian yang representatif.
- Penetration test XSS, CSRF, SQLi, brute force, session fixation, dan upload.
- Kompatibilitas lintas versi PHP, MySQL/MariaDB, dan browser.

## Lingkungan pengujian
- PHP CLI tersedia untuk pemeriksaan sintaks dan fungsi hash.
- Node.js tersedia untuk pemeriksaan sintaks JavaScript.
- MySQL/MariaDB dan browser aplikasi tidak dijalankan dalam lingkungan ini.

## Kesimpulan
Paket telah dimodifikasi dan melewati pemeriksaan sintaks PHP/JavaScript serta uji unit terbatas untuk fungsi hash password. Paket belum menjalani pengujian integrasi database, browser, keamanan dinamis, backup/restore, atau penerimaan pengguna. Karena itu, paket tidak dinyatakan siap produksi sebelum daftar uji yang belum dilakukan diselesaikan pada staging XAMPP.
