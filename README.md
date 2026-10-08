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
   ADMIN_PASSWORD = "gunakan-password-kuat-minimal-12-karakter"
   ```

   Lalu jalankan:

   ```powershell
   php spark admin:create
   ```

   Perintah tersebut membuat atau memperbarui akun admin. Jangan membagikan nilai kredensial `.env`.

4. Kandidat mendaftar melalui `/register`; pendaftaran publik selalu membuat role kandidat. Admin masuk melalui `/login`, memilih kandidat pada `/admin`, membuka dokumen, dan menandainya valid atau meminta revisi. Permintaan revisi wajib disertai alasan. Kandidat melihat status dan catatan pada dashboard, lalu dapat mengunggah ulang hanya dokumen yang perlu diganti.

Email konfirmasi upload dan email permintaan revisi memakai konfigurasi Email CodeIgniter. Jika pengiriman gagal, kegagalan dicatat ke log; status dokumen tetap tersimpan di database.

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
