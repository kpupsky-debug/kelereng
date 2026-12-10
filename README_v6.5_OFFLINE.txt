CAT KPU PASANGKAYU v6.5 - PAKET OFFLINE XAMPP

FITUR PEMBARUAN v6.5
- Header ruang ujian memakai warna merah bata/off-white sangat muda (bukan pink).
- Identitas/nama peserta diperbesar dan ditebalkan.
- Pilihan ukuran font soal: A (Normal), A (Medium), A (Large). Pilihan tersimpan pada browser.
- Panel Navigasi Nomor Soal diperbesar sekitar 30% (lebar 350 px), dirapatkan ke sisi kanan.
- Tombol navigasi 100 nomor tetap 10 kolom agar seluruh nomor terlihat tanpa scroll panel.
- Fungsi dan data aplikasi dipertahankan.

INSTALASI OFFLINE
1. Ekstrak folder 01_CAT_KPU_Offline_XAMPP ke C:\xampp\htdocs\cat-kpu.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Import database.sql melalui http://localhost/phpmyadmin. Buat database cbt_pro bila belum ada.
4. Pastikan config.php menggunakan DB_HOST 127.0.0.1, DB_NAME cbt_pro, DB_USER root, DB_PASS kosong (default XAMPP).
5. Buka http://localhost/cat-kpu.
6. Ganti password akun awal dan lakukan backup database secara berkala.

CATATAN
- Offline hanya tersedia dari komputer/server lokal atau LAN yang dikonfigurasi.
- Uji tampilan pada resolusi komputer pelaksanaan ujian. Pada layar kecil layout akan menjadi satu kolom.
