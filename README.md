# Seleksi Direksi

## Menjalankan portal kandidat dan admin

Portal menyimpan akun, metadata unggahan, dan hasil review di MySQL. File dokumen disimpan di `writable/uploads/candidate/<id-kandidat>/`, di luar direktori publik.

1. Siapkan database MySQL kosong dan atur koneksi CodeIgniter di `.env` (jangan simpan kredensial ke Git):

   ```ini
   database.default.hostname = localhost
   database.default.database = nama_database
   database.default.username = nama_user
   database.default.password = password_database
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

2. Jalankan migrasi:

   ```powershell
   php spark migrate
   ```

3. Buat admin pertama dengan mengisi konfigurasi lokal `.env`, tanpa memilih role admin melalui form registrasi:

   ```ini
   ADMIN_NIK = "NIK_ADMIN"
   ADMIN_NAME = "Nama Admin"
   ADMIN_EMAIL = "admin@example.test"
   ADMIN_PASSWORD = "password-kuat-minimal-8-karakter"
   ```

   Lalu jalankan:

   ```powershell
   php spark admin:create
   ```

   Perintah tersebut membuat atau memperbarui akun admin. Jangan membagikan nilai kredensial `.env`.

4. Kandidat mendaftar melalui `/register` menggunakan password minimal 8 karakter; pendaftaran publik selalu membuat role kandidat. Tautan `/forgot-password` mengirim tautan reset satu kali yang kedaluwarsa dalam 60 menit; pengiriman dibatasi satu kali per akun setiap 60 detik. Login tersedia melalui endpoint khusus yang tidak ditautkan pada halaman publik. Admin memilih kandidat pada `/admin`, membuka tab unggahan, data DRH, atau dokumen wajib, lalu memberi status Memenuhi Syarat atau Tidak Memenuhi Syarat. Status Tidak Memenuhi Syarat wajib disertai alasan. Kandidat melihat status dan catatan pada dashboard, lalu dapat mengunggah ulang dokumen yang perlu diperbaiki.

Email konfirmasi dokumen yang diunggah memakai konfigurasi Email CodeIgniter. Notifikasi email untuk hasil review admin saat ini dinonaktifkan; status review dan catatan tetap tersedia pada dashboard kandidat.

Dashboard kandidat memiliki dua tab: “Unggah Dokumen” yang menggabungkan dokumen identitas dan dokumen persyaratan, serta formulir Daftar Riwayat Hidup dengan daftar pendidikan/pengalaman yang bisa ditambah. Dokumen aktif meliputi: (1) Kartu Tanda Penduduk (KTP), (2) Nomor Pokok Wajib Pajak (NPWP), (3) Kartu Keluarga, (4) Pas foto berwarna terbaru ukuran 4 × 6 cm berlatar belakang merah, (5) Ijazah asli pendidikan terakhir, (6) Surat Keterangan Sehat Jasmani, Rohani, dan Bebas Narkotika yang diterbitkan Rumah Sakit Pemerintah paling rendah Tipe B, (7) Surat Keterangan Catatan Kepolisian (SKCK) Polda yang masih berlaku, (8) Surat pernyataan bersedia cuti di luar tanggungan negara atau mengundurkan diri sebagai PNS apabila terpilih, (9) SK Pangkat Terakhir untuk jabatan PNS, (10) SK Jabatan Terakhir untuk jabatan PNS, (11) Surat Pernyataan Bersedia Bekerja Penuh Waktu, (12) Surat Pernyataan Tidak ada keterikatan Media Massa, (13) Surat Pernyataan Tidak Menjadi Anggota Partai Politik, (14) Pakta Integritas, (15) Surat Pernyataan Bersedia Mengundurkan Diri jika Dokumen Tidak Benar, dan (16) Form Daftar Riwayat Hidup. Form Pendaftaran adalah PDF internal yang dibuat otomatis, tetapi tidak lagi ditampilkan sebagai dokumen unggah aktif. Berkas unduhan formulir disediakan pada direktori publik untuk DRH dan surat pernyataan yang diperlukan. Kandidat tetap dapat memanfaatkan pembuatan PDF DRH terisi otomatis (menggunakan font Arial sesuai template resmi) dari tab Data Pribadi & DRH. NIP wajib untuk Direktur Keuangan dan Direktur SDM dan Umum. Kandidat memilih jabatan yang dilamar saat login pertama. Instal dependensi melalui `composer install` agar generator PDF TCPDF tersedia. File dan data DRH dipisahkan berdasarkan akun kandidat; admin dapat meninjau semua unggahan pada satu tab dan membaca data DRH dari detail kandidat. Migrasi `2026-11-17-000008_ReorderCandidateDocumentCatalogToSixteen.php` memperbarui katalog menjadi urutan resmi dan mengarsipkan Form Pendaftaran ke dokumen internal.

Perubahan pada formulir DRH disimpan sebagai draf otomatis; status penyimpanan menampilkan waktu, kegagalan, dan opsi untuk mencoba lagi. Progres kelengkapan DRH ditampilkan per bagian. Tombol “Simpan Daftar Riwayat Hidup” tetap diperlukan untuk menjalankan validasi akhir dan membuat PDF DRH. Dashboard kandidat memprioritaskan langkah berikutnya, mengarahkan kandidat langsung ke dokumen yang perlu dilengkapi/diperbaiki, dan membedakan status belum diunggah, menunggu review, memenuhi syarat, serta perlu perbaikan. Antrean admin dapat dicari berdasarkan nama, e-mail, atau NIK, dan disaring menurut status dokumen maupun jabatan.

Batas setiap unggahan adalah 2 MB; pas foto hanya menerima JPG/PNG dan format dokumen lainnya menerima PDF/DOC/DOCX/JPG/PNG. Backend memvalidasi ulang format dan ukuran. Pastikan konfigurasi PHP `upload_max_filesize` sekurang-kurangnya `2M` dan `post_max_size` cukup untuk keseluruhan berkas yang dikirim dalam satu formulir (misalnya `32M`).

### Menjalankan tes

Pastikan ekstensi PHP SQLite3 aktif untuk koneksi database uji, lalu jalankan seluruh suite PHPUnit:

```powershell
vendor\bin\phpunit
```

Tes unit untuk alur pratinjau dan unggah pas foto di browser:

```powershell
node --test tests\frontend\candidate-drh-photo.test.js tests\frontend\candidate-dashboard-tabs.test.js
```

Sebelum produksi, jalankan smoke test di staging dengan akun kandidat uji:

1. Pastikan aplikasi memakai HTTPS, session cookie aman, dan kredensial produksi hanya tersedia melalui secret environment.
2. Verifikasi batas upload PHP (`upload_max_filesize` dan `post_max_size`) serta izin tulis direktori `writable/uploads`.
3. Uji unggah pas foto dan dokumen, file tidak valid, ukuran melebihi batas, kegagalan jaringan, serta penolakan request tanpa token CSRF yang valid; pastikan UI dan status tersimpan tetap konsisten.
4. Lengkapi dan simpan DRH, lalu periksa PDF yang dihasilkan dan bahwa foto tampil utuh.
5. Uji navigasi tab dengan keyboard dan layout dashboard pada viewport ponsel.

### Mengaktifkan email melalui SMTP RRI

Tambahkan konfigurasi berikut ke `.env` lokal. Untuk `SMTP_SERVER`, gunakan satu host saja; nama host `mail.rri.go.id` direkomendasikan, atau gunakan alamat IP yang diberikan administrator email jika host tidak dapat dijangkau. Isi password langsung di file lokal dan jangan bagikan atau commit `.env`:

```ini
SMTP_SERVER = "mail.rri.go.id"
SMTP_PORT = 587
SMTP_USERNAME = "alamat-akun-pengirim@rri.go.id"
SMTP_PASSWORD = "isi-password-smtp-di-lokal"
FROM_EMAIL = "alamat-akun-pengirim@rri.go.id"
email.fromName = "Panitia Seleksi LPP RRI"
email.SMTPCrypto = "tls"
email.SMTPTimeout = 10
```

Pastikan `FROM_EMAIL` merupakan alamat yang diizinkan server SMTP untuk mengirim, idealnya sama dengan `SMTP_USERNAME`. Restart server CodeIgniter setelah mengubah `.env`, kemudian uji dengan mengunggah dokumen sebagai kandidat atau meminta revisi sebagai admin. Jika gagal, periksa `writable/logs` dan minta admin email RRI mengonfirmasi akses jaringan ke host SMTP, autentikasi, serta dukungan STARTTLS pada port 587. Simpan password sebagai secret pada server produksi.
