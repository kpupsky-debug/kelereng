CAT/CBT KPU PASANGKAYU v6.3 — PANDUAN INSTALASI / UPGRADE

A. INSTALASI BARU
1. Ekstrak folder paket ke C:\xampp\htdocs\cat-kpu
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buat database cbt_pro melalui phpMyAdmin.
4. Import database.sql ke database cbt_pro.
5. Periksa config.php: DB_HOST, DB_NAME, DB_USER, DB_PASS.
6. Buka http://localhost/cat-kpu
7. Login memakai akun awal yang tercantum di database.sql.
8. Segera ubah password admin contoh sebelum aplikasi digunakan.

B. UPGRADE DARI VERSI LAMA
1. Hentikan penggunaan aplikasi selama proses upgrade.
2. Backup database MySQL dan seluruh folder aplikasi, terutama uploads dan config.php.
3. Ekstrak paket v6.3 ke folder sementara.
4. Salin file aplikasi v6.3 ke folder aplikasi lama.
5. Pertahankan config.php lama dan folder uploads lama. Jangan menimpa data unggahan.
6. Pastikan file .htaccess root dan uploads ikut tersalin.
7. Tidak ada SQL migration baru yang wajib dijalankan untuk v6.3.
8. Buka aplikasi dan lakukan hard refresh browser.
9. Login sebagai admin/panitia. Hash SHA-256 lama akan dimigrasikan ke password_hash setelah login berhasil.
10. Uji login peserta, termasuk password yang dibuat melalui menu Reset Password.

C. BACKUP
1. Buka phpMyAdmin, pilih database cbt_pro, pilih Export, gunakan format SQL.
2. Salin seluruh folder aplikasi termasuk uploads ke media backup terpisah.
3. Simpan backup dengan tanggal dan batasi aksesnya karena dapat memuat data peserta/kredensial.

D. RESTORE
1. Hentikan aplikasi dan buat folder kerja terpisah.
2. Kembalikan folder aplikasi dan uploads dari backup.
3. Buat database cbt_pro (atau database kosong yang sesuai config.php).
4. Import file SQL backup melalui phpMyAdmin.
5. Periksa DB_HOST, DB_NAME, DB_USER, DB_PASS di config.php.
6. Uji login administrator dan peserta sebelum aplikasi dibuka kembali.

E. CATATAN PENTING
- Aplikasi dirancang untuk PHP native + MySQL/MariaDB dan aset offline.
- File .htaccess membutuhkan Apache dengan AllowOverride sesuai.
- Jangan gunakan akun root tanpa password jika aplikasi dapat diakses dari jaringan yang tidak dipercaya.
- Kolom PlainPassword peserta masih dipakai oleh alur ekspor kredensial lama; lindungi backup dan akses database.
- Lihat CHANGELOG_CAT_KPU_v6.3.md, SECURITY_AUDIT_v6.3.md, dan TEST_REPORT_v6.3.md.
