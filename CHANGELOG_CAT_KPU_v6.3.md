# CAT/CBT KPU Pasangkayu v6.3 — Changelog

## Perubahan pada paket ini
- Penyegaran UI/UX melalui lapisan CSS tambahan: palet enterprise navy-merah, komponen lebih konsisten, ruang dan tipografi diperhalus, tabel/form/card diperbarui, serta breakpoint mobile diperkuat.
- Markup, ID komponen, alur navigasi, dan fungsi aplikasi lama dipertahankan untuk mengurangi risiko regresi.
- Pengaturan viewport diperbaiki agar pengguna dapat melakukan zoom untuk aksesibilitas.
- Password baru kini dibuat menggunakan `password_hash()` dengan algoritma default PHP.
- Login administrator mendukung verifikasi hash SHA-256 lama dan melakukan migrasi otomatis ke `password_hash()` setelah login berhasil.
- Password peserta tetap kompatibel dengan akun lama; login kini membaca `PlainPassword` agar password yang dibuat melalui fitur Reset Password dapat digunakan. Jika kolom tersebut kosong, nomor pendaftaran tetap menjadi fallback.
- Validasi gambar base64 diperketat: base64 strict, batas 5 MB, pemeriksaan signature/tipe gambar, nama file aman, dan penanganan kegagalan tulis.
- Folder `uploads` dilindungi dari directory listing dan eksekusi file skrip melalui `.htaccess`.
- File konfigurasi, SQL, dan dokumentasi diblokir dari akses HTTP langsung melalui `.htaccess` root.
- API menambahkan header `nosniff`, kebijakan cache no-store, dan Referrer-Policy.
- Detail exception PDO tidak lagi dikirim mentah ke browser; detail teknis dicatat ke log PHP.

## Kompatibilitas
- Tetap menggunakan PHP native + MySQL/MariaDB.
- Aset JavaScript, CSS, ikon, font, Excel, dan MathJax tetap lokal/offline.
- Tidak ada perubahan destruktif pada tabel atau kolom database.
- Tidak diperlukan migrasi SQL baru untuk perubahan v6.3. Hash password dimigrasikan otomatis pada login sukses.


## v6.3.1 – Perbaikan kestabilan panel token
- Mengunci lebar tombol aktif/nonaktif dan badge status agar pergantian label tidak menggeser elemen.
- Menetapkan area countdown dan kode token dengan tinggi tetap.
- Menggunakan grid responsif khusus pada kartu token; perubahan dibatasi pada panel Token & Keamanan Browser CBT.


## v6.3.2 – Penyesuaian panel token dan navigasi ujian
- Menata ulang kartu manajemen token mengikuti referensi: status/tombol di kiri dan kode/countdown di kanan.
- Menghapus heading/subheading terpisah untuk Token & Keamanan Browser CBT.
- Memperbarui deskripsi Manajemen Jadwal & Konfigurasi Ujian sesuai permintaan.
- Memperbaiki pesan status mode token manual agar tidak menampilkan pesan token nonaktif.
- Mengubah navigasi nomor soal menjadi grid 10 kolom dengan tombol lebih ringkas untuk menampilkan hingga 100 nomor dalam panel yang lebih pendek.
