CAT/CBT KPU KABUPATEN PASANGKAYU v5.5 — XAMPP OFFLINE
PHP 8.x | MySQL/MariaDB | Full Offline

INSTALASI BARU
1. Ekstrak folder aplikasi ke C:\xampp\htdocs\cat-kpu.
2. Jalankan Apache dan MySQL di XAMPP.
3. Import database.sql melalui phpMyAdmin.
4. Periksa config.php untuk nama database, user, dan password.
5. Akses http://localhost/cat-kpu.
6. Login dengan akun administrator yang telah disiapkan; segera ganti password bawaan.

PEMBARUAN DARI v5.4
1. Backup folder aplikasi dan database.
2. Timpa file aplikasi dengan paket v5.5; pertahankan config.php dan uploads.
3. Jalankan upgrade_v5.5.sql melalui phpMyAdmin. Alternatif: API membuat tabel role_permissions
   otomatis jika akun database memiliki izin CREATE, SELECT, INSERT, dan UPDATE.
4. Bersihkan cache browser (Ctrl+F5).
5. Login sebagai Super Admin, buka Pengaturan > Hak Akses, atur ceklis Operator, lalu Simpan.

FITUR UTAMA v5.5
- Matriks hak akses Operator granular per menu dan tindakan.
- Validasi izin di backend untuk setiap endpoint yang dipetakan.
- Super Admin selalu memiliki akses penuh.
- Operator tidak dapat menaikkan akun menjadi Super Admin.
- Izin tersimpan di tabel role_permissions dan berlaku pada request berikutnya.

Baca README_CAT_KPU_v5.5.txt untuk detail dan LAPORAN_PENGUJIAN_CAT_KPU_v5.5.md
untuk cakupan pemeriksaan. Integrasi MySQL dan pengujian lapangan tetap harus dilakukan.
