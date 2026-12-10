CAT/CBT SELEKSI BADAN AD HOC — KPU KABUPATEN PASANGKAYU
Versi paket: v5.5 | XAMPP Offline / PHP 8.x / MySQL atau MariaDB

IDENTITAS INSTANSI
Instansi: KPU KABUPATEN PASANGKAYU
Alamat: Jl. Ir. Soekarno
Pimpinan: M. Alkahfi R. Lidda

FITUR v5.5 — HAK AKSES GRANULAR
1. Super Admin memiliki akses penuh dan tidak dibatasi oleh matriks Operator.
2. Super Admin dapat mengatur ceklis kewenangan Operator melalui Pengaturan > Hak Akses.
3. Izin dipecah berdasarkan menu dan tindakan: lihat, tambah, ubah, hapus, impor, ekspor,
   cetak, reset login, tambah waktu, force submit, kelola log, penilaian, dan pengaturan token.
4. Matriks disimpan di tabel role_permissions dan dibaca ulang oleh backend pada setiap request.
5. Menu dan tombol yang tidak diizinkan disembunyikan dari antarmuka Operator.
6. API memvalidasi izin di server. Operator tidak dapat membuat, mengubah, atau menghapus akun
   Super Admin, serta tidak dapat mengangkat dirinya sendiri menjadi Super Admin.
7. Pengaturan hak akses hanya dapat dibuka dan diubah oleh Super Admin.

INSTALASI BARU
1. Salin folder project ke C:\xampp\htdocs\cat-kpu
2. Jalankan Apache dan MySQL dari XAMPP.
3. Import database.sql melalui phpMyAdmin.
4. Periksa config.php (DB_HOST, DB_NAME, DB_USER, DB_PASS).
5. Akses http://localhost/cat-kpu dan login dengan akun administrator yang sudah disiapkan.

PEMBARUAN DARI v5.4
1. Backup seluruh folder aplikasi dan database terlebih dahulu.
2. Ekstrak paket v5.5, lalu timpa file aplikasi lama. Pertahankan config.php dan folder uploads.
3. Jalankan upgrade_v5.5.sql satu kali melalui phpMyAdmin. Alternatifnya, API akan membuat
   tabel role_permissions otomatis pada request login/admin pertama jika user database
   memiliki izin CREATE TABLE, SELECT, INSERT, dan UPDATE.
4. Buka kembali aplikasi dan tekan Ctrl+F5.
5. Login sebagai Super Admin, buka Pengaturan > Hak Akses, atur ceklis Operator, lalu Simpan.

DEFAULT OPERATOR
Akses awal yang diaktifkan: Dashboard Monitoring, lihat Peserta Seleksi, lihat Wilayah Kerja,
lihat Ruang & Panitia, lihat Jadwal CAT, lihat Monitoring, lihat Hasil Seleksi, dan cetak rekap.
Semua izin tambah/ubah/hapus, impor/ekspor, reset login, tambah waktu, force submit, pengaturan
identitas, bank soal, token, dan hak akses nonaktif secara default.

CATATAN KEAMANAN
- Matriks ini berlaku untuk seluruh akun dengan peran OPERATOR.
- Super Admin selalu memiliki seluruh izin.
- Hak akses backend adalah otoritas; menyembunyikan tombol/menu hanya peningkatan UX.
- Operator yang diberi akses edit Admin hanya dapat mengelola akun Operator, bukan Super Admin.
- Pembatasan SubjectIDs/materi uji tetap berlaku sebagai pembatas tambahan.
- Uji setiap kombinasi izin pada akun Operator terpisah sebelum operasional resmi.


PEMBARUAN FITUR:
- Token ujian mendukung mode Otomatis (rotasi 5 menit) dan Manual (rotasi otomatis nonaktif).
- Data peserta memiliki pilihan Jenis Kelamin (Laki-laki/Perempuan).
- Menu Manajemen Peserta Seleksi menyediakan ekspor User & Password Peserta ke Excel (.xlsx).
- Kolom Gender pada database dibuat otomatis saat aplikasi pertama kali memuat data peserta; tidak perlu menjalankan SQL manual.
