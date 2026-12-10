# Panduan koneksi CAT KPU Pasangkayu v6.5 ke TiDB Cloud Starter

## Kondisi paket

Paket ini tetap memakai XAMPP secara default. `config.php` sekarang dapat membaca konfigurasi database dari environment variables. Jika variabel tersebut tidak diatur, aplikasi tetap mencoba koneksi lokal `127.0.0.1:3306`, database `cbt_pro`, user `root`, password kosong.

**TiDB Cloud hanya menyediakan server database.** File PHP aplikasi tetap harus ditempatkan pada hosting/server yang mendukung PHP dan PDO MySQL. GitHub menyimpan source code; GitHub Pages tidak dapat menjalankan PHP.

## A. Siapkan TiDB Cloud Starter

1. Buat cluster TiDB Cloud Starter dari https://tidbcloud.com/.
2. Pilih region terdekat yang tersedia untuk mayoritas pengguna aplikasi.
3. Dari cluster, buka **Connect** dan pilih koneksi public.
4. Buat/generate password database dan simpan secara rahasia.
5. Catat hostname, port, username, dan password yang ditampilkan. Jangan menebak username/hostname; gunakan nilai persis dari halaman Connect.
6. Unduh/salin CA certificate yang ditunjukkan oleh instruksi koneksi TiDB. Simpan di server aplikasi, di luar folder publik web, misalnya `/home/USER/private/tidb-ca.pem`.
7. Atur IP Access List/firewall TiDB agar hanya alamat IP publik server hosting aplikasi yang diizinkan. Jangan membuka akses luas jika tidak diperlukan.

## B. Buat database dan impor skema

Database bawaan aplikasi bernama `cbt_pro`, sesuai `database.sql`.

Jika SQL Editor TiDB menerima seluruh dump, jalankan `database.sql` melalui editor/import yang disediakan. Untuk dump yang lebih besar atau jika editor menolak beberapa statement, gunakan klien MySQL dari server/komputer yang dapat menjangkau endpoint TiDB:

```bash
mysql --host='HOST_DARI_TIDB' --port=4000 --user='USERNAME_DARI_TIDB' --password --ssl-mode=VERIFY_IDENTITY --ssl-ca='/path/tidb-ca.pem' < database.sql
```

Ganti host, username, port, dan path CA dengan nilai aktual dari TiDB. Jangan tulis password langsung pada perintah; masukkan saat diminta.

Setelah impor, pastikan database `cbt_pro` dan tabel-tabelnya muncul. Dump ini berisi struktur dan data awal yang memang ada dalam file SQL; data yang tersimpan di database XAMPP saat ini tidak otomatis ikut terbawa. Jika perlu membawa data produksi, lakukan Export dari phpMyAdmin lalu impor ke database cloud setelah backup dan uji migrasi.

## C. Atur environment variables pada hosting PHP

Isi melalui menu Environment Variables/Secrets di panel hosting. Jangan commit rahasia ini ke GitHub.

| Variable | Isi |
|---|---|
| `DB_HOST` | Hostname endpoint TiDB dari menu Connect |
| `DB_PORT` | Port yang ditampilkan TiDB (umumnya 4000) |
| `DB_NAME` | `cbt_pro` |
| `DB_USER` | Username persis dari TiDB |
| `DB_PASS` | Password TiDB |
| `DB_SSL_REQUIRED` | `true` |
| `DB_SSL_CA` | Path absolut CA certificate di server |

Pastikan hosting mengaktifkan ekstensi PHP `pdo_mysql`. Restart/reload aplikasi setelah menyimpan environment variables.

## D. Tetap gunakan XAMPP secara lokal

Tidak perlu mengubah apa pun untuk penggunaan lokal. Jika environment variables cloud tidak diatur, konfigurasi default tetap:

- Host: `127.0.0.1`
- Port: `3306`
- Database: `cbt_pro`
- User: `root`
- Password: kosong
- TLS: tidak diwajibkan untuk koneksi loopback lokal

## E. Catatan sebelum digunakan untuk ujian

1. TiDB kompatibel dengan protokol MySQL, tetapi tidak berarti setiap perilaku MySQL/MariaDB identik. Uji semua alur aplikasi pada salinan database terlebih dahulu.
2. Jalankan uji login admin/operator/peserta, pengelolaan peserta, bank soal, mulai ujian, simpan jawaban, submit, penilaian, laporan, dan ekspor.
3. Lakukan uji beban dengan jumlah pengguna serentak yang realistis. Angka 100 pengguna bukan jaminan otomatis; hasil bergantung pada kuota, ukuran query, konfigurasi PHP hosting, jaringan, dan beban aplikasi.
4. Jangan gunakan akun/password database pada kode frontend atau JavaScript.
5. Jangan memasukkan database berisi NIK, nomor pendaftaran, password, atau data pribadi peserta ke repository GitHub publik.
6. Simpan backup terpisah dan uji prosedur restore.

## F. Yang belum dilakukan otomatis

Paket ini menyiapkan lapisan konfigurasi agar aplikasi bisa diarahkan ke TiDB. Cluster TiDB, akun/password, CA certificate, firewall/IP allowlist, hosting PHP, dan proses impor database harus dibuat/dikonfigurasi oleh pemilik akun. Paket ini tidak mengandung kredensial TiDB dan tidak otomatis meng-host aplikasi di GitHub.
