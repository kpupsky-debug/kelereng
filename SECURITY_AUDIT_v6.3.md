# Catatan Audit Keamanan — CAT/CBT KPU Pasangkayu v6.3

## Perbaikan yang diterapkan
1. Password baru memakai `password_hash()` dan diverifikasi memakai `password_verify()`.
2. Hash SHA-256 lama tetap dapat diverifikasi untuk transisi; setelah autentikasi sukses, hash akun administrator/panitia diperbarui ke format modern.
3. Login peserta menggunakan password tersimpan yang dipakai oleh fitur reset password; fallback nomor pendaftaran dipertahankan untuk akun lama.
4. Validasi upload gambar memeriksa base64, ukuran maksimal 5 MB, signature gambar dan MIME yang cocok. SVG tidak diterima sebagai unggahan gambar.
5. `.htaccess` melarang directory listing dan eksekusi skrip pada folder uploads.
6. `.htaccess` root membatasi akses HTTP langsung ke `config.php`, file SQL, dan file dokumentasi/skrip instalasi.
7. API mengirim header `X-Content-Type-Options: nosniff`, `Cache-Control: no-store`, dan `Referrer-Policy: same-origin`.
8. Detail exception PDO dicatat di log server dan pesan generik dikirim ke klien untuk mengurangi kebocoran detail SQL.

## Risiko residual yang wajib diketahui
- Kolom `students.PlainPassword` masih menyimpan password peserta dalam bentuk teks karena fitur ekspor/cetak kredensial lama mengandalkannya. Ini tetap merupakan risiko. Menghapus atau mengubahnya membutuhkan desain ulang fitur distribusi kredensial dan persetujuan kebijakan operasional; perubahan tersebut sengaja tidak dilakukan agar fungsi lama tidak hilang.
- Database awal masih menyertakan akun contoh `admin` / `admin123`. Ganti password admin segera setelah instalasi, dan jangan gunakan kredensial contoh pada jaringan produksi.
- `APP_SALT` lama tetap ada hanya untuk memverifikasi hash SHA-256 lama selama masa transisi. Password baru tidak memakai salt statis tersebut.
- Konfigurasi bawaan XAMPP memakai user database `root` tanpa password. Untuk lingkungan yang dapat diakses jaringan, buat user database khusus dengan hak minimum dan password kuat.
- Aplikasi masih memakai token sesi aplikasi yang dikelola pada tabel `user_sessions`; deployment harus memakai HTTPS jika diakses lintas jaringan yang tidak sepenuhnya dipercaya.
- Pembatasan HTTP melalui `.htaccess` bergantung pada Apache dengan `AllowOverride` yang mengizinkan aturan direktori. Verifikasi konfigurasi Apache lokal.
- Audit ini tidak membuktikan bebas XSS/CSRF atau seluruh kemungkinan otorisasi salah. UI memiliki banyak titik rendering HTML dinamis; lakukan pengujian penetrasi dan review kontekstual sebelum eksposur internet.

## Rekomendasi sebelum produksi
- Ganti kredensial admin contoh dan kredensial database.
- Batasi akses Apache/MySQL ke jaringan internal yang diperlukan; jangan membuka phpMyAdmin ke jaringan publik.
- Backup database dan folder uploads sebelum setiap upgrade.
- Jalankan uji role, uji endpoint negatif, uji unggah berkas, dan uji restore backup di lingkungan staging.
- Rencanakan penghapusan penyimpanan plaintext password dengan mekanisme distribusi ulang kredensial yang aman.
