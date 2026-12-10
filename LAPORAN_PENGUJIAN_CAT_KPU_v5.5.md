# Laporan perubahan dan pemeriksaan CAT/CBT KPU Pasangkayu v5.5

## Perubahan
- Matriks hak akses Operator dapat diatur Super Admin per menu dan tindakan.
- Kewenangan disimpan pada tabel `role_permissions` dengan kunci `RoleName + PermissionKey`.
- Super Admin selalu memperoleh seluruh izin dan tidak dibatasi oleh matriks Operator.
- Backend memetakan API ke permission key dan memeriksa izin pada setiap request.
- `requireAdmin()` dapat mengizinkan Operator hanya jika API request saat ini memiliki permission key yang sesuai.
- Menu dan tombol terkait disembunyikan berdasarkan izin yang dimiliki Operator.
- Operator tidak dapat membuat/mengubah akun menjadi Super Admin, memakai username khusus `admin`, atau menetapkan `SubjectIDs=ALL`.
- Pengelolaan matriks hak akses hanya tersedia untuk Super Admin.
- Migrasi `upgrade_v5.5.sql` menambahkan tabel dan seed izin awal tanpa menimpa pilihan yang sudah ada.

## Pemeriksaan statis yang dijalankan
- `php -l api.php`: lulus.
- `node --check` pada seluruh blok JavaScript inline: lulus.
- Konsistensi 54 permission key antara katalog backend dan skrip migrasi: lulus.
- Pemeriksaan struktur ZIP: lulus.

## Belum diuji pada lingkungan ini
- Integrasi MySQL/MariaDB aktual dan eksekusi migrasi.
- Login dua akun (Super Admin dan Operator) secara bersamaan.
- Uji matriks izin positif/negatif terhadap seluruh endpoint di browser.
- Uji CRUD dan pembatasan SubjectIDs dengan data riil/simulasi.

## Uji penerimaan yang disarankan
1. Login Super Admin, pastikan semua menu terlihat.
2. Nonaktifkan `participants.delete`, simpan, lalu login sebagai Operator: tombol hapus peserta harus hilang.
3. Coba panggil endpoint `deleteStudent` sebagai Operator: server harus mengembalikan penolakan.
4. Aktifkan `participants.edit` tanpa `participants.delete`: Operator dapat mengedit tetapi tidak dapat menghapus.
5. Aktifkan `monitoring.add_time` saja: tombol tambah waktu tersedia, sedangkan reset login/force submit tetap ditolak.
6. Pastikan Operator tidak dapat mengubah akun Super Admin atau mengubah role menjadi Super Admin.
7. Ubah matriks saat Operator sedang login; permintaan berikutnya harus mengikuti izin terbaru.
8. Pastikan Super Admin tetap dapat mengakses semua fitur meskipun seluruh ceklis Operator dimatikan.
